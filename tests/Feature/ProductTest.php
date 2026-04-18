<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function actingAsUserWithTenant(): User
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $this->actingAs($user);

        return $user;
    }

    // --- index ---

    public function test_index_requires_authentication(): void
    {
        $this->get(route('products.index'))->assertRedirect(route('login'));
    }

    public function test_index_lists_only_tenant_products(): void
    {
        $user = $this->actingAsUserWithTenant();

        $ownProduct = Product::factory()->create(['tenant_id' => $user->tenant_id]);
        $otherProduct = Product::factory()->create(); // different tenant

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee($ownProduct->name)
            ->assertDontSee($otherProduct->name);
    }

    public function test_index_filters_by_search(): void
    {
        $user = $this->actingAsUserWithTenant();

        Product::factory()->create(['tenant_id' => $user->tenant_id, 'name' => 'Blue Widget']);
        Product::factory()->create(['tenant_id' => $user->tenant_id, 'name' => 'Red Gadget']);

        $this->get(route('products.index', ['search' => 'Blue']))
            ->assertOk()
            ->assertSee('Blue Widget')
            ->assertDontSee('Red Gadget');
    }

    public function test_index_filters_by_status(): void
    {
        $user = $this->actingAsUserWithTenant();

        Product::factory()->active()->create(['tenant_id' => $user->tenant_id, 'name' => 'Active One']);
        Product::factory()->draft()->create(['tenant_id' => $user->tenant_id, 'name' => 'Draft One']);

        $this->get(route('products.index', ['status' => 'active']))
            ->assertOk()
            ->assertSee('Active One')
            ->assertDontSee('Draft One');
    }

    // --- create ---

    public function test_create_page_is_accessible(): void
    {
        $this->actingAsUserWithTenant();

        $this->get(route('products.create'))->assertOk();
    }

    // --- store ---

    public function test_store_creates_product_for_tenant(): void
    {
        $user = $this->actingAsUserWithTenant();

        $this->post(route('products.store'), [
            'name' => 'New Widget',
            'slug' => 'new-widget',
            'sku' => 'WDG-001',
            'description' => 'A great widget.',
            'price' => '29.99',
            'status' => 'active',
            'sort_order' => 0,
        ])->assertRedirect();

        $this->assertDatabaseHas('products', [
            'tenant_id' => $user->tenant_id,
            'name' => 'New Widget',
            'slug' => 'new-widget',
            'price' => '29.99',
            'status' => 'active',
        ]);
    }

    public function test_store_requires_name_price_status(): void
    {
        $this->actingAsUserWithTenant();

        $this->post(route('products.store'), [])
            ->assertSessionHasErrors(['name', 'price', 'status', 'slug']);
    }

    public function test_store_rejects_duplicate_slug_within_tenant(): void
    {
        $user = $this->actingAsUserWithTenant();
        Product::factory()->create(['tenant_id' => $user->tenant_id, 'slug' => 'my-product']);

        $this->post(route('products.store'), [
            'name' => 'Other',
            'slug' => 'my-product',
            'price' => '10.00',
            'status' => 'draft',
        ])->assertSessionHasErrors('slug');
    }

    public function test_store_allows_same_slug_across_tenants(): void
    {
        $user = $this->actingAsUserWithTenant();

        $otherTenant = Tenant::factory()->create();
        Product::factory()->create(['tenant_id' => $otherTenant->id, 'slug' => 'shared-slug']);

        $this->post(route('products.store'), [
            'name' => 'My Product',
            'slug' => 'shared-slug',
            'price' => '10.00',
            'status' => 'draft',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('products', [
            'tenant_id' => $user->tenant_id,
            'slug' => 'shared-slug',
        ]);
    }

    // --- show ---

    public function test_show_displays_own_product(): void
    {
        $user = $this->actingAsUserWithTenant();
        $product = Product::factory()->create(['tenant_id' => $user->tenant_id]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee($product->name);
    }

    public function test_show_blocks_access_to_other_tenant_product(): void
    {
        $this->actingAsUserWithTenant();
        $otherProduct = Product::factory()->create(); // different tenant

        $this->get(route('products.show', $otherProduct))->assertNotFound();
    }

    // --- edit ---

    public function test_edit_page_is_accessible_for_own_product(): void
    {
        $user = $this->actingAsUserWithTenant();
        $product = Product::factory()->create(['tenant_id' => $user->tenant_id]);

        $this->get(route('products.edit', $product))->assertOk();
    }

    // --- update ---

    public function test_update_modifies_product(): void
    {
        $user = $this->actingAsUserWithTenant();
        $product = Product::factory()->create(['tenant_id' => $user->tenant_id]);

        $this->put(route('products.update', $product), [
            'name' => 'Updated Name',
            'slug' => 'updated-name',
            'price' => '49.99',
            'status' => 'active',
            'sort_order' => 1,
        ])->assertRedirect(route('products.show', $product));

        $this->assertModelExists($product->fresh());
        $this->assertSame('Updated Name', $product->fresh()->name);
    }

    public function test_update_blocks_other_tenant_product(): void
    {
        $this->actingAsUserWithTenant();
        $otherProduct = Product::factory()->create();

        $this->put(route('products.update', $otherProduct), [
            'name' => 'Hacked',
            'slug' => 'hacked',
            'price' => '1.00',
            'status' => 'active',
        ])->assertNotFound();
    }

    // --- destroy ---

    public function test_destroy_deletes_own_product(): void
    {
        $user = $this->actingAsUserWithTenant();
        $product = Product::factory()->create(['tenant_id' => $user->tenant_id]);

        $this->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_destroy_blocks_other_tenant_product(): void
    {
        $this->actingAsUserWithTenant();
        $otherProduct = Product::factory()->create();

        $this->delete(route('products.destroy', $otherProduct))->assertNotFound();

        $this->assertModelExists($otherProduct);
    }

    // --- image upload ---

    public function test_store_uploads_image(): void
    {
        Storage::fake('public');
        $user = $this->actingAsUserWithTenant();

        $this->post(route('products.store'), [
            'name' => 'Widget',
            'slug' => 'widget',
            'price' => '10.00',
            'status' => 'draft',
            'image' => UploadedFile::fake()->create('product.jpg', 100, 'image/jpeg'),
        ])->assertSessionHasNoErrors();

        $product = Product::where('tenant_id', $user->tenant_id)->first();
        $this->assertNotNull($product->image_path);
        Storage::disk('public')->assertExists($product->image_path);
    }

    public function test_update_replaces_old_image(): void
    {
        Storage::fake('public');
        $user = $this->actingAsUserWithTenant();
        $product = Product::factory()->create([
            'tenant_id' => $user->tenant_id,
            'image_path' => 'products/old.jpg',
        ]);
        Storage::disk('public')->put('products/old.jpg', 'old');

        $this->put(route('products.update', $product), [
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => $product->price,
            'status' => $product->status->value,
            'image' => UploadedFile::fake()->create('new.jpg', 100, 'image/jpeg'),
        ])->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing('products/old.jpg');
        $this->assertNotSame('products/old.jpg', $product->fresh()->image_path);
    }

    public function test_destroy_deletes_image_from_storage(): void
    {
        Storage::fake('public');
        $user = $this->actingAsUserWithTenant();
        $product = Product::factory()->create([
            'tenant_id' => $user->tenant_id,
            'image_path' => 'products/photo.jpg',
        ]);
        Storage::disk('public')->put('products/photo.jpg', 'data');

        $this->delete(route('products.destroy', $product));

        Storage::disk('public')->assertMissing('products/photo.jpg');
    }

    public function test_store_rejects_non_image_file(): void
    {
        $this->actingAsUserWithTenant();

        $this->post(route('products.store'), [
            'name'   => 'Widget',
            'slug'   => 'widget',
            'price'  => '10.00',
            'status' => 'draft',
            'image'  => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('image');
    }

    public function test_store_rejects_image_exceeding_max_size(): void
    {
        $this->actingAsUserWithTenant();

        $this->post(route('products.store'), [
            'name'   => 'Widget',
            'slug'   => 'widget',
            'price'  => '10.00',
            'status' => 'draft',
            'image'  => UploadedFile::fake()->create('big.jpg', 3 * 1024, 'image/jpeg'),
        ])->assertSessionHasErrors('image');
    }

    public function test_update_rejects_duplicate_slug_within_tenant(): void
    {
        $user = $this->actingAsUserWithTenant();
        Product::factory()->create(['tenant_id' => $user->tenant_id, 'slug' => 'taken-slug']);
        $product = Product::factory()->create(['tenant_id' => $user->tenant_id, 'slug' => 'my-slug']);

        $this->put(route('products.update', $product), [
            'name'   => $product->name,
            'slug'   => 'taken-slug',
            'price'  => $product->price,
            'status' => $product->status->value,
        ])->assertSessionHasErrors('slug');
    }

    public function test_update_allows_keeping_own_slug(): void
    {
        $user = $this->actingAsUserWithTenant();
        $product = Product::factory()->create(['tenant_id' => $user->tenant_id, 'slug' => 'my-slug']);

        $this->put(route('products.update', $product), [
            'name'   => 'Updated Name',
            'slug'   => 'my-slug',
            'price'  => $product->price,
            'status' => $product->status->value,
        ])->assertSessionHasNoErrors();
    }

    public function test_store_rejects_duplicate_sku_within_tenant(): void
    {
        $user = $this->actingAsUserWithTenant();
        Product::factory()->create(['tenant_id' => $user->tenant_id, 'sku' => 'SKU-001']);

        $this->post(route('products.store'), [
            'name'   => 'Another Widget',
            'slug'   => 'another-widget',
            'sku'    => 'SKU-001',
            'price'  => '10.00',
            'status' => 'draft',
        ])->assertSessionHasErrors('sku');
    }

    public function test_store_allows_same_sku_across_tenants(): void
    {
        $user = $this->actingAsUserWithTenant();
        $otherTenant = Tenant::factory()->create();
        Product::factory()->create(['tenant_id' => $otherTenant->id, 'sku' => 'SHARED-SKU']);

        $this->post(route('products.store'), [
            'name'   => 'My Widget',
            'slug'   => 'my-widget',
            'sku'    => 'SHARED-SKU',
            'price'  => '10.00',
            'status' => 'draft',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('products', ['tenant_id' => $user->tenant_id, 'sku' => 'SHARED-SKU']);
    }

    public function test_update_rejects_duplicate_sku_within_tenant(): void
    {
        $user = $this->actingAsUserWithTenant();
        Product::factory()->create(['tenant_id' => $user->tenant_id, 'sku' => 'TAKEN-SKU']);
        $product = Product::factory()->create(['tenant_id' => $user->tenant_id, 'sku' => 'MY-SKU']);

        $this->put(route('products.update', $product), [
            'name'   => $product->name,
            'slug'   => $product->slug,
            'sku'    => 'TAKEN-SKU',
            'price'  => $product->price,
            'status' => $product->status->value,
        ])->assertSessionHasErrors('sku');
    }
}
