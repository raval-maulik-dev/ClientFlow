<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Purchase;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function actingAsUserWithTenant(): User
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $this->actingAs($user);

        return $user;
    }

    public function test_reports_page_requires_authentication(): void
    {
        $this->get(route('reports.index'))->assertRedirect(route('login'));
    }

    public function test_reports_page_loads_successfully(): void
    {
        $this->actingAsUserWithTenant();

        $this->get(route('reports.index'))->assertOk();
    }

    public function test_reports_page_shows_correct_top_customer(): void
    {
        $user = $this->actingAsUserWithTenant();

        $topCustomer = Customer::factory()->create(['tenant_id' => $user->tenant_id, 'name' => 'Top Spender']);
        $otherCustomer = Customer::factory()->create(['tenant_id' => $user->tenant_id, 'name' => 'Low Spender']);

        Purchase::factory()->completed()->create([
            'tenant_id' => $user->tenant_id,
            'customer_id' => $topCustomer->id,
            'total_amount' => 1000,
        ]);
        Purchase::factory()->completed()->create([
            'tenant_id' => $user->tenant_id,
            'customer_id' => $otherCustomer->id,
            'total_amount' => 50,
        ]);

        $this->get(route('reports.index'))
            ->assertOk()
            ->assertSeeInOrder(['Top Spender', 'Low Spender']);
    }

    public function test_reports_only_shows_own_tenant_data(): void
    {
        $user = $this->actingAsUserWithTenant();

        $ownCustomer = Customer::factory()->create(['tenant_id' => $user->tenant_id, 'name' => 'Own Customer']);
        Purchase::factory()->completed()->create([
            'tenant_id' => $user->tenant_id,
            'customer_id' => $ownCustomer->id,
            'total_amount' => 200,
        ]);

        $otherTenant = Tenant::factory()->create();
        $otherCustomer = Customer::factory()->create(['tenant_id' => $otherTenant->id, 'name' => 'Other Tenant Customer']);
        Purchase::factory()->completed()->create([
            'tenant_id' => $otherTenant->id,
            'customer_id' => $otherCustomer->id,
            'total_amount' => 9999,
        ]);

        $this->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Own Customer')
            ->assertDontSee('Other Tenant Customer');
    }

    public function test_reports_page_shows_empty_states_with_no_data(): void
    {
        $this->actingAsUserWithTenant();

        $this->get(route('reports.index'))
            ->assertOk()
            ->assertSee('No completed purchases in the last 12 months')
            ->assertSee('No customer data yet')
            ->assertSee('No product sales data yet')
            ->assertSee('No purchases recorded yet');
    }
}
