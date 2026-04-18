<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\FollowUp;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function userWithTenant(): User
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $this->actingAs($user);

        return $user;
    }

    private function otherTenantUser(): User
    {
        $tenant = Tenant::factory()->create();

        return User::factory()->create(['tenant_id' => $tenant->id]);
    }

    // --- Customer ---

    public function test_user_without_tenant_is_redirected_to_onboarding_on_customers(): void
    {
        $user = User::factory()->create(['tenant_id' => null]);
        $this->actingAs($user);

        $this->get(route('customers.index'))->assertRedirect(route('onboarding.show'));
    }

    public function test_user_can_view_own_tenant_customer(): void
    {
        $user = $this->userWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);

        $this->get(route('customers.show', $customer))->assertOk();
    }

    public function test_user_cannot_view_other_tenant_customer(): void
    {
        $this->userWithTenant();
        $other = Customer::factory()->create();

        $this->get(route('customers.show', $other))->assertNotFound();
    }

    public function test_user_cannot_update_other_tenant_customer(): void
    {
        $this->userWithTenant();
        $other = Customer::factory()->create();

        $this->put(route('customers.update', $other), ['name' => 'Hacked'])->assertNotFound();
    }

    public function test_user_cannot_delete_other_tenant_customer(): void
    {
        $this->userWithTenant();
        $other = Customer::factory()->create();

        $this->delete(route('customers.destroy', $other))->assertNotFound();
    }

    // --- Product ---

    public function test_user_without_tenant_is_redirected_to_onboarding_on_products(): void
    {
        $user = User::factory()->create(['tenant_id' => null]);
        $this->actingAs($user);

        $this->get(route('products.index'))->assertRedirect(route('onboarding.show'));
    }

    public function test_user_can_view_own_tenant_product(): void
    {
        $user = $this->userWithTenant();
        $product = Product::factory()->create(['tenant_id' => $user->tenant_id]);

        $this->get(route('products.show', $product))->assertOk();
    }

    public function test_user_cannot_view_other_tenant_product(): void
    {
        $this->userWithTenant();
        $other = Product::factory()->create();

        $this->get(route('products.show', $other))->assertNotFound();
    }

    public function test_user_cannot_update_other_tenant_product(): void
    {
        $this->userWithTenant();
        $other = Product::factory()->create();

        $this->put(route('products.update', $other), [
            'name' => 'Hacked', 'slug' => 'hacked', 'price' => '1.00', 'status' => 'active',
        ])->assertNotFound();
    }

    public function test_user_cannot_delete_other_tenant_product(): void
    {
        $this->userWithTenant();
        $other = Product::factory()->create();

        $this->delete(route('products.destroy', $other))->assertNotFound();
    }

    // --- Purchase ---

    public function test_user_without_tenant_is_redirected_to_onboarding_on_purchases(): void
    {
        $user = User::factory()->create(['tenant_id' => null]);
        $this->actingAs($user);

        $this->get(route('purchases.index'))->assertRedirect(route('onboarding.show'));
    }

    public function test_user_can_view_own_tenant_purchase(): void
    {
        $user = $this->userWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);
        $purchase = Purchase::factory()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $customer->id]);

        $this->get(route('purchases.show', $purchase))->assertOk();
    }

    public function test_user_cannot_view_other_tenant_purchase(): void
    {
        $this->userWithTenant();
        $other = Purchase::factory()->create();

        $this->get(route('purchases.show', $other))->assertNotFound();
    }

    public function test_user_cannot_delete_other_tenant_purchase(): void
    {
        $this->userWithTenant();
        $other = Purchase::factory()->create();

        $this->delete(route('purchases.destroy', $other))->assertNotFound();
    }

    // --- FollowUp ---

    public function test_user_without_tenant_is_redirected_to_onboarding_on_follow_ups(): void
    {
        $user = User::factory()->create(['tenant_id' => null]);
        $this->actingAs($user);

        $this->get(route('follow-ups.index'))->assertRedirect(route('onboarding.show'));
    }

    public function test_user_can_edit_own_tenant_follow_up(): void
    {
        $user = $this->userWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);
        $followUp = FollowUp::factory()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $customer->id]);

        $this->get(route('follow-ups.edit', $followUp))->assertOk();
    }

    public function test_user_cannot_edit_other_tenant_follow_up(): void
    {
        $this->userWithTenant();
        $other = FollowUp::factory()->create();

        $this->get(route('follow-ups.edit', $other))->assertNotFound();
    }

    public function test_user_cannot_complete_other_tenant_follow_up(): void
    {
        $this->userWithTenant();
        $other = FollowUp::factory()->pending()->create();

        $this->patch(route('follow-ups.complete', $other))->assertNotFound();
    }

    public function test_user_cannot_skip_other_tenant_follow_up(): void
    {
        $this->userWithTenant();
        $other = FollowUp::factory()->pending()->create();

        $this->patch(route('follow-ups.skip', $other))->assertNotFound();
    }

    public function test_user_cannot_delete_other_tenant_follow_up(): void
    {
        $this->userWithTenant();
        $other = FollowUp::factory()->create();

        $this->delete(route('follow-ups.destroy', $other))->assertNotFound();
    }
}
