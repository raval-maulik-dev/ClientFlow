<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function tenant(array $attributes = []): Tenant
    {
        return Tenant::factory()->create(array_merge(['slug' => 'acme'], $attributes));
    }

    // --- catalog listing ---

    public function test_catalog_is_publicly_accessible(): void
    {
        $this->tenant();

        $this->get(route('catalog.show', 'acme'))->assertOk();
    }

    public function test_catalog_returns_404_for_unknown_slug(): void
    {
        $this->get(route('catalog.show', 'does-not-exist'))->assertNotFound();
    }

    public function test_catalog_shows_only_active_products(): void
    {
        $tenant = $this->tenant();

        Product::factory()->active()->create(['tenant_id' => $tenant->id, 'name' => 'Visible Product']);
        Product::factory()->inactive()->create(['tenant_id' => $tenant->id, 'name' => 'Hidden Inactive']);
        Product::factory()->draft()->create(['tenant_id' => $tenant->id, 'name' => 'Hidden Draft']);

        $this->get(route('catalog.show', $tenant->slug))
            ->assertSee('Visible Product')
            ->assertDontSee('Hidden Inactive')
            ->assertDontSee('Hidden Draft');
    }

    public function test_catalog_does_not_leak_products_from_other_tenants(): void
    {
        $this->tenant();
        $other = Tenant::factory()->create(['slug' => 'other']);

        Product::factory()->active()->create(['tenant_id' => $other->id, 'name' => 'Other Tenant Product']);

        $this->get(route('catalog.show', 'acme'))
            ->assertDontSee('Other Tenant Product');
    }

    // --- price visibility ---

    public function test_prices_hidden_from_guests_when_show_prices_enabled(): void
    {
        $tenant = $this->tenant(['catalog_show_prices' => true]);
        Product::factory()->active()->create(['tenant_id' => $tenant->id, 'price' => 49.99]);

        $this->get(route('catalog.show', $tenant->slug))
            ->assertSee('Log in to see price')
            ->assertDontSee('49.99');
    }

    public function test_prices_visible_to_logged_in_users_when_show_prices_enabled(): void
    {
        $tenant = $this->tenant(['catalog_show_prices' => true]);
        Product::factory()->active()->create(['tenant_id' => $tenant->id, 'price' => 49.99]);
        $user = User::factory()->create(['tenant_id' => $tenant->id]);

        $this->actingAs($user)
            ->get(route('catalog.show', $tenant->slug))
            ->assertSee('49.99')
            ->assertDontSee('Log in to see price');
    }

    public function test_prices_always_hidden_when_show_prices_disabled(): void
    {
        $tenant = $this->tenant(['catalog_show_prices' => false]);
        Product::factory()->active()->create(['tenant_id' => $tenant->id, 'price' => 49.99]);
        $user = User::factory()->create(['tenant_id' => $tenant->id]);

        $this->get(route('catalog.show', $tenant->slug))
            ->assertDontSee('49.99')
            ->assertDontSee('Log in to see price');

        $this->actingAs($user)
            ->get(route('catalog.show', $tenant->slug))
            ->assertDontSee('49.99')
            ->assertDontSee('Log in to see price');
    }

    // --- product detail page ---

    public function test_product_detail_page_is_publicly_accessible(): void
    {
        $tenant = $this->tenant();
        $product = Product::factory()->active()->create(['tenant_id' => $tenant->id, 'slug' => 'widget-pro']);

        $this->get(route('catalog.product', [$tenant->slug, $product->slug]))->assertOk();
    }

    public function test_product_detail_returns_404_for_inactive_product(): void
    {
        $tenant = $this->tenant();
        $product = Product::factory()->inactive()->create(['tenant_id' => $tenant->id, 'slug' => 'hidden-widget']);

        $this->get(route('catalog.product', [$tenant->slug, $product->slug]))->assertNotFound();
    }

    public function test_product_detail_returns_404_for_wrong_tenant(): void
    {
        $this->tenant();
        $other = Tenant::factory()->create(['slug' => 'other']);
        $product = Product::factory()->active()->create(['tenant_id' => $other->id, 'slug' => 'other-widget']);

        $this->get(route('catalog.product', ['acme', $product->slug]))->assertNotFound();
    }

    // --- dedicated catalog settings endpoint ---

    public function test_catalog_price_toggle_updates_only_catalog_setting(): void
    {
        $tenant = $this->tenant(['catalog_show_prices' => false]);
        $user = User::factory()->owner()->create(['tenant_id' => $tenant->id]);

        $this->actingAs($user)
            ->patch(route('settings.catalog.update'), ['catalog_show_prices' => '1'])
            ->assertRedirect(route('settings.show'));

        $this->assertTrue($tenant->fresh()->catalog_show_prices);
    }
}
