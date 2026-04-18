<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PurchaseTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function actingAsUserWithTenant(): User
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $this->actingAs($user);

        return $user;
    }

    private function validPayload(User $user, array $overrides = []): array
    {
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);
        $product = Product::factory()->create(['tenant_id' => $user->tenant_id, 'status' => 'active']);

        return array_merge([
            'customer_id' => $customer->id,
            'purchased_at' => '2026-01-15',
            'status' => 'completed',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2, 'unit_price' => 50.00],
            ],
        ], $overrides);
    }

    // --- index ---

    public function test_index_requires_authentication(): void
    {
        $this->get(route('purchases.index'))->assertRedirect(route('login'));
    }

    public function test_index_lists_only_tenant_purchases(): void
    {
        $user = $this->actingAsUserWithTenant();

        $ownCustomer = Customer::factory()->create(['tenant_id' => $user->tenant_id, 'name' => 'Own Customer']);
        Purchase::factory()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $ownCustomer->id]);
        $otherCustomer = Customer::factory()->create(['name' => 'Other Customer']);
        Purchase::factory()->create(['tenant_id' => $otherCustomer->tenant_id, 'customer_id' => $otherCustomer->id]);

        $this->get(route('purchases.index'))
            ->assertOk()
            ->assertSee('Own Customer')
            ->assertDontSee('Other Customer');
    }

    public function test_index_filters_by_status(): void
    {
        $user = $this->actingAsUserWithTenant();
        $completedCustomer = Customer::factory()->create(['tenant_id' => $user->tenant_id, 'name' => 'Completed Buyer']);
        $pendingCustomer = Customer::factory()->create(['tenant_id' => $user->tenant_id, 'name' => 'Pending Buyer']);

        Purchase::factory()->completed()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $completedCustomer->id]);
        Purchase::factory()->pending()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $pendingCustomer->id]);

        $this->get(route('purchases.index', ['status' => 'completed']))
            ->assertOk()
            ->assertSee('Completed Buyer')
            ->assertDontSee('Pending Buyer');
    }

    // --- create ---

    public function test_create_requires_authentication(): void
    {
        $this->get(route('purchases.create'))->assertRedirect(route('login'));
    }

    public function test_create_page_loads(): void
    {
        $this->actingAsUserWithTenant();

        $this->get(route('purchases.create'))->assertOk();
    }

    public function test_create_pre_selects_customer_from_query_string(): void
    {
        $user = $this->actingAsUserWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);

        $this->get(route('purchases.create', ['customer_id' => $customer->id]))
            ->assertOk()
            ->assertSee($customer->name);
    }

    // --- store ---

    public function test_store_requires_authentication(): void
    {
        $this->post(route('purchases.store'))->assertRedirect(route('login'));
    }

    public function test_store_creates_purchase_with_items_and_correct_total(): void
    {
        $user = $this->actingAsUserWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);
        $product = Product::factory()->create(['tenant_id' => $user->tenant_id, 'status' => 'active']);

        $response = $this->post(route('purchases.store'), [
            'customer_id' => $customer->id,
            'purchased_at' => '2026-01-15',
            'status' => 'completed',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 3, 'unit_price' => 20.00],
                ['product_id' => $product->id, 'quantity' => 1, 'unit_price' => 15.50],
            ],
        ]);

        $purchase = Purchase::where('customer_id', $customer->id)->first();
        $this->assertNotNull($purchase);
        $response->assertRedirect(route('purchases.show', $purchase));
        $this->assertEquals(75.50, (float) $purchase->total_amount);
        $this->assertCount(2, $purchase->items);
    }

    public function test_store_sets_tenant_id_from_authenticated_user(): void
    {
        $user = $this->actingAsUserWithTenant();
        $payload = $this->validPayload($user);

        $this->post(route('purchases.store'), $payload);

        $this->assertDatabaseHas('purchases', ['tenant_id' => $user->tenant_id]);
    }

    public function test_store_calculates_item_subtotals(): void
    {
        $user = $this->actingAsUserWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);
        $product = Product::factory()->create(['tenant_id' => $user->tenant_id, 'status' => 'active']);

        $this->post(route('purchases.store'), [
            'customer_id' => $customer->id,
            'purchased_at' => '2026-01-15',
            'status' => 'completed',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 4, 'unit_price' => 12.50],
            ],
        ]);

        $this->assertDatabaseHas('purchase_items', ['quantity' => 4, 'unit_price' => 12.50, 'subtotal' => 50.00]);
    }

    public function test_store_validates_required_fields(): void
    {
        $this->actingAsUserWithTenant();

        $this->post(route('purchases.store'), [])
            ->assertSessionHasErrors(['customer_id', 'purchased_at', 'status', 'items']);
    }

    public function test_store_requires_at_least_one_item(): void
    {
        $user = $this->actingAsUserWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);

        $this->post(route('purchases.store'), [
            'customer_id' => $customer->id,
            'purchased_at' => '2026-01-15',
            'status' => 'completed',
            'items' => [],
        ])->assertSessionHasErrors(['items']);
    }

    public function test_store_rejects_customer_from_another_tenant(): void
    {
        $user = $this->actingAsUserWithTenant();
        $otherCustomer = Customer::factory()->create();
        $product = Product::factory()->create(['tenant_id' => $user->tenant_id, 'status' => 'active']);

        $this->post(route('purchases.store'), [
            'customer_id' => $otherCustomer->id,
            'purchased_at' => '2026-01-15',
            'status' => 'completed',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1, 'unit_price' => 10.00],
            ],
        ])->assertSessionHasErrors(['customer_id']);
    }

    public function test_store_rejects_product_from_another_tenant(): void
    {
        $user = $this->actingAsUserWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);
        $otherProduct = Product::factory()->create(['status' => 'active']);

        $this->post(route('purchases.store'), [
            'customer_id' => $customer->id,
            'purchased_at' => '2026-01-15',
            'status' => 'completed',
            'items' => [
                ['product_id' => $otherProduct->id, 'quantity' => 1, 'unit_price' => 10.00],
            ],
        ])->assertSessionHasErrors(['items.0.product_id']);
    }

    // --- show ---

    public function test_show_requires_authentication(): void
    {
        $purchase = Purchase::factory()->create();
        $this->get(route('purchases.show', $purchase))->assertRedirect(route('login'));
    }

    public function test_show_displays_own_purchase(): void
    {
        $user = $this->actingAsUserWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);
        $purchase = Purchase::factory()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $customer->id]);

        $this->get(route('purchases.show', $purchase))->assertOk();
    }

    public function test_show_returns_404_for_other_tenant_purchase(): void
    {
        $this->actingAsUserWithTenant();
        $otherPurchase = Purchase::factory()->create();

        $this->get(route('purchases.show', $otherPurchase))->assertNotFound();
    }

    // --- edit ---

    public function test_edit_requires_authentication(): void
    {
        $purchase = Purchase::factory()->create();
        $this->get(route('purchases.edit', $purchase))->assertRedirect(route('login'));
    }

    public function test_edit_displays_own_purchase(): void
    {
        $user = $this->actingAsUserWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);
        $purchase = Purchase::factory()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $customer->id]);

        $this->get(route('purchases.edit', $purchase))->assertOk();
    }

    public function test_edit_returns_404_for_other_tenant_purchase(): void
    {
        $this->actingAsUserWithTenant();
        $otherPurchase = Purchase::factory()->create();

        $this->get(route('purchases.edit', $otherPurchase))->assertNotFound();
    }

    // --- update ---

    public function test_update_requires_authentication(): void
    {
        $purchase = Purchase::factory()->create();
        $this->put(route('purchases.update', $purchase))->assertRedirect(route('login'));
    }

    public function test_update_modifies_purchase_and_replaces_items(): void
    {
        $user = $this->actingAsUserWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);
        $product = Product::factory()->create(['tenant_id' => $user->tenant_id, 'status' => 'active']);
        $purchase = Purchase::factory()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $customer->id]);
        PurchaseItem::factory()->create(['purchase_id' => $purchase->id, 'product_id' => $product->id]);

        $newProduct = Product::factory()->create(['tenant_id' => $user->tenant_id, 'status' => 'active']);

        $this->put(route('purchases.update', $purchase), [
            'customer_id' => $customer->id,
            'purchased_at' => '2026-03-01',
            'status' => 'refunded',
            'items' => [
                ['product_id' => $newProduct->id, 'quantity' => 5, 'unit_price' => 10.00],
            ],
        ])->assertRedirect(route('purchases.show', $purchase));

        $purchase->refresh();
        $this->assertEquals('refunded', $purchase->status);
        $this->assertEquals(50.00, (float) $purchase->total_amount);
        $this->assertCount(1, $purchase->items);
        $this->assertEquals($newProduct->id, $purchase->items->first()->product_id);
    }

    public function test_update_returns_404_for_other_tenant_purchase(): void
    {
        $user = $this->actingAsUserWithTenant();
        $otherPurchase = Purchase::factory()->create();
        $payload = $this->validPayload($user);

        $this->put(route('purchases.update', $otherPurchase), $payload)->assertNotFound();
    }

    // --- destroy ---

    public function test_destroy_requires_authentication(): void
    {
        $purchase = Purchase::factory()->create();
        $this->delete(route('purchases.destroy', $purchase))->assertRedirect(route('login'));
    }

    public function test_destroy_deletes_own_purchase_and_items(): void
    {
        $user = $this->actingAsUserWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);
        $product = Product::factory()->create(['tenant_id' => $user->tenant_id, 'status' => 'active']);
        $purchase = Purchase::factory()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $customer->id]);
        $item = PurchaseItem::factory()->create(['purchase_id' => $purchase->id, 'product_id' => $product->id]);

        $this->delete(route('purchases.destroy', $purchase))
            ->assertRedirect(route('purchases.index'));

        $this->assertModelMissing($purchase);
        $this->assertModelMissing($item);
    }

    public function test_destroy_returns_404_for_other_tenant_purchase(): void
    {
        $this->actingAsUserWithTenant();
        $otherPurchase = Purchase::factory()->create();

        $this->delete(route('purchases.destroy', $otherPurchase))->assertNotFound();
    }
}
