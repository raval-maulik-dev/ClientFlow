<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PlanEnforcementTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function userWithPlan(array $planAttributes): User
    {
        $plan = Plan::factory()->create($planAttributes);
        $tenant = Tenant::factory()->create();
        Subscription::factory()->active()->create(['tenant_id' => $tenant->id, 'plan_id' => $plan->id]);
        $user = User::factory()->owner()->create(['tenant_id' => $tenant->id]);
        $this->actingAs($user);

        return $user;
    }

    private function userWithoutSubscription(): User
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->owner()->create(['tenant_id' => $tenant->id]);
        $this->actingAs($user);

        return $user;
    }

    /**
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function planDefaults(array $overrides = []): array
    {
        return array_merge([
            'max_customers' => null,
            'max_users'     => null,
            'features'      => ['reports' => true, 'export' => true],
        ], $overrides);
    }

    // --- max_customers ---

    public function test_customer_store_blocked_when_at_limit(): void
    {
        $user = $this->userWithPlan($this->planDefaults(['max_customers' => 1]));

        Customer::factory()->create(['tenant_id' => $user->tenant_id]);

        $this->post(route('customers.store'), ['name' => 'New Customer'])
            ->assertRedirect(route('customers.index'));
    }

    public function test_customer_index_shows_limit_message_after_blocked_store(): void
    {
        $user = $this->userWithPlan($this->planDefaults(['max_customers' => 1]));

        Customer::factory()->create(['tenant_id' => $user->tenant_id]);

        $this->followRedirects(
            $this->post(route('customers.store'), ['name' => 'New Customer'])
        )->assertSee("reached your plan", false);
    }

    public function test_customer_create_redirects_when_at_limit(): void
    {
        $user = $this->userWithPlan($this->planDefaults(['max_customers' => 1]));

        Customer::factory()->create(['tenant_id' => $user->tenant_id]);

        $this->get(route('customers.create'))
            ->assertRedirect(route('customers.index'));
    }

    public function test_customer_store_allowed_below_limit(): void
    {
        $user = $this->userWithPlan($this->planDefaults(['max_customers' => 5]));

        Customer::factory()->count(4)->create(['tenant_id' => $user->tenant_id]);

        $response = $this->post(route('customers.store'), ['name' => 'New Customer']);

        $this->assertSame(5, Customer::count());
        $response->assertRedirect(route('customers.show', Customer::orderByDesc('id')->first()));
    }

    public function test_customer_store_unrestricted_without_subscription(): void
    {
        $user = $this->userWithoutSubscription();

        Customer::factory()->count(50)->create(['tenant_id' => $user->tenant_id]);

        $this->post(route('customers.store'), ['name' => 'One More Customer'])
            ->assertRedirect();

        $this->assertSame(51, Customer::count());
    }

    // --- max_users ---

    public function test_invite_blocked_when_at_user_limit(): void
    {
        Mail::fake();

        // Tenant already has 1 user (the owner), so a limit of 1 is immediately hit
        $this->userWithPlan($this->planDefaults(['max_users' => 1]));

        $this->post(route('settings.users.send-invite'), ['email' => 'new@example.com'])
            ->assertRedirect(route('settings.users.index'));

        $this->assertDatabaseMissing('user_invitations', ['email' => 'new@example.com']);
    }

    public function test_users_index_shows_limit_message_after_blocked_invite(): void
    {
        Mail::fake();

        $this->userWithPlan($this->planDefaults(['max_users' => 1]));

        $this->followRedirects(
            $this->post(route('settings.users.send-invite'), ['email' => 'new@example.com'])
        )->assertSee("reached your plan", false);
    }

    public function test_invite_allowed_below_user_limit(): void
    {
        Mail::fake();

        $this->userWithPlan($this->planDefaults(['max_users' => 5]));

        $this->post(route('settings.users.send-invite'), ['email' => 'new@example.com'])
            ->assertRedirect(route('settings.users.index'));

        $this->assertDatabaseHas('user_invitations', ['email' => 'new@example.com']);
    }

    // --- reports feature ---

    public function test_reports_page_redirects_when_feature_disabled(): void
    {
        $this->userWithPlan($this->planDefaults(['features' => ['reports' => false, 'export' => true]]));

        $this->get(route('reports.index'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_reports_page_shows_data_when_feature_enabled(): void
    {
        $this->userWithPlan($this->planDefaults());

        $this->get(route('reports.index'))
            ->assertOk();
    }

    public function test_reports_page_accessible_without_subscription(): void
    {
        $this->userWithoutSubscription();

        $this->get(route('reports.index'))
            ->assertOk();
    }

    // --- catalog feature ---

    public function test_catalog_hidden_when_feature_disabled(): void
    {
        $plan = Plan::factory()->create($this->planDefaults(['features' => ['reports' => true, 'export' => true, 'catalog' => false]]));
        $tenant = Tenant::factory()->create(['slug' => 'acme-gated']);
        Subscription::factory()->active()->create(['tenant_id' => $tenant->id, 'plan_id' => $plan->id]);

        $this->get(route('catalog.show', $tenant->slug))->assertNotFound();
    }

    public function test_catalog_accessible_when_feature_enabled(): void
    {
        $plan = Plan::factory()->create($this->planDefaults(['features' => ['reports' => true, 'export' => true, 'catalog' => true]]));
        $tenant = Tenant::factory()->create(['slug' => 'acme-open']);
        Subscription::factory()->active()->create(['tenant_id' => $tenant->id, 'plan_id' => $plan->id]);

        $this->get(route('catalog.show', $tenant->slug))->assertOk();
    }

    public function test_catalog_accessible_without_subscription(): void
    {
        Tenant::factory()->create(['slug' => 'acme-no-sub']);

        $this->get(route('catalog.show', 'acme-no-sub'))->assertOk();
    }
}
