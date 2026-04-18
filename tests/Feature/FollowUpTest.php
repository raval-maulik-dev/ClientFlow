<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\FollowUp;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class FollowUpTest extends TestCase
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

        return array_merge([
            'customer_id' => $customer->id,
            'type' => 'call',
            'due_at' => now()->addDays(3)->format('Y-m-d\TH:i'),
            'notes' => null,
            'user_id' => null,
        ], $overrides);
    }

    // --- index ---

    public function test_index_requires_authentication(): void
    {
        $this->get(route('follow-ups.index'))->assertRedirect(route('login'));
    }

    public function test_index_lists_only_tenant_follow_ups(): void
    {
        $user = $this->actingAsUserWithTenant();

        $ownCustomer = Customer::factory()->create(['tenant_id' => $user->tenant_id, 'name' => 'Own Customer']);
        FollowUp::factory()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $ownCustomer->id]);

        $otherCustomer = Customer::factory()->create(['name' => 'Other Customer']);
        FollowUp::factory()->create(['tenant_id' => $otherCustomer->tenant_id, 'customer_id' => $otherCustomer->id]);

        $this->get(route('follow-ups.index'))
            ->assertOk()
            ->assertSee('Own Customer')
            ->assertDontSee('Other Customer');
    }

    public function test_index_filters_by_status(): void
    {
        $user = $this->actingAsUserWithTenant();
        $pendingCustomer = Customer::factory()->create(['tenant_id' => $user->tenant_id, 'name' => 'Pending Person']);
        $completedCustomer = Customer::factory()->create(['tenant_id' => $user->tenant_id, 'name' => 'Completed Person']);

        FollowUp::factory()->pending()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $pendingCustomer->id]);
        FollowUp::factory()->completed()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $completedCustomer->id]);

        $this->get(route('follow-ups.index', ['status' => 'completed']))
            ->assertOk()
            ->assertSee('Completed Person')
            ->assertDontSee('Pending Person');
    }

    // --- create ---

    public function test_create_requires_authentication(): void
    {
        $this->get(route('follow-ups.create'))->assertRedirect(route('login'));
    }

    public function test_create_page_loads(): void
    {
        $this->actingAsUserWithTenant();

        $this->get(route('follow-ups.create'))->assertOk();
    }

    public function test_create_pre_selects_customer_from_query_string(): void
    {
        $user = $this->actingAsUserWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);

        $this->get(route('follow-ups.create', ['customer_id' => $customer->id]))
            ->assertOk()
            ->assertSee($customer->name);
    }

    // --- store ---

    public function test_store_requires_authentication(): void
    {
        $this->post(route('follow-ups.store'))->assertRedirect(route('login'));
    }

    public function test_store_creates_follow_up(): void
    {
        $user = $this->actingAsUserWithTenant();
        $payload = $this->validPayload($user, ['type' => 'email', 'notes' => 'Discuss renewal']);

        $this->post(route('follow-ups.store'), $payload)
            ->assertRedirect(route('follow-ups.index'));

        $this->assertDatabaseHas('follow_ups', [
            'tenant_id' => $user->tenant_id,
            'type' => 'email',
            'status' => 'pending',
        ]);
    }

    public function test_store_redirects_to_customer_when_redirect_to_customer_set(): void
    {
        $user = $this->actingAsUserWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);
        $payload = $this->validPayload($user, ['customer_id' => $customer->id, 'redirect_to' => 'customer']);

        $this->post(route('follow-ups.store'), $payload)
            ->assertRedirect(route('customers.show', $customer));
    }

    public function test_store_validates_required_fields(): void
    {
        $this->actingAsUserWithTenant();

        $this->post(route('follow-ups.store'), [])
            ->assertSessionHasErrors(['customer_id', 'type', 'due_at']);
    }

    public function test_store_rejects_customer_from_another_tenant(): void
    {
        $user = $this->actingAsUserWithTenant();
        $otherCustomer = Customer::factory()->create();
        $payload = $this->validPayload($user, ['customer_id' => $otherCustomer->id]);

        $this->post(route('follow-ups.store'), $payload)
            ->assertSessionHasErrors(['customer_id']);
    }

    public function test_store_rejects_invalid_type(): void
    {
        $user = $this->actingAsUserWithTenant();
        $payload = $this->validPayload($user, ['type' => 'telegram']);

        $this->post(route('follow-ups.store'), $payload)
            ->assertSessionHasErrors(['type']);
    }

    // --- edit ---

    public function test_edit_requires_authentication(): void
    {
        $followUp = FollowUp::factory()->create();
        $this->get(route('follow-ups.edit', $followUp))->assertRedirect(route('login'));
    }

    public function test_edit_displays_own_follow_up(): void
    {
        $user = $this->actingAsUserWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);
        $followUp = FollowUp::factory()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $customer->id]);

        $this->get(route('follow-ups.edit', $followUp))->assertOk();
    }

    public function test_edit_returns_404_for_other_tenant_follow_up(): void
    {
        $this->actingAsUserWithTenant();
        $otherFollowUp = FollowUp::factory()->create();

        $this->get(route('follow-ups.edit', $otherFollowUp))->assertNotFound();
    }

    // --- update ---

    public function test_update_requires_authentication(): void
    {
        $followUp = FollowUp::factory()->create();
        $this->put(route('follow-ups.update', $followUp))->assertRedirect(route('login'));
    }

    public function test_update_modifies_follow_up(): void
    {
        $user = $this->actingAsUserWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);
        $followUp = FollowUp::factory()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $customer->id]);

        $this->put(route('follow-ups.update', $followUp), [
            'customer_id' => $customer->id,
            'type' => 'meeting',
            'due_at' => now()->addWeek()->format('Y-m-d\TH:i'),
            'notes' => 'Updated notes',
        ])->assertRedirect(route('follow-ups.index'));

        $this->assertEquals('meeting', $followUp->fresh()->type);
        $this->assertEquals('Updated notes', $followUp->fresh()->notes);
    }

    public function test_update_returns_404_for_other_tenant_follow_up(): void
    {
        $user = $this->actingAsUserWithTenant();
        $otherFollowUp = FollowUp::factory()->create();
        $payload = $this->validPayload($user);

        $this->put(route('follow-ups.update', $otherFollowUp), $payload)->assertNotFound();
    }

    // --- destroy ---

    public function test_destroy_requires_authentication(): void
    {
        $followUp = FollowUp::factory()->create();
        $this->delete(route('follow-ups.destroy', $followUp))->assertRedirect(route('login'));
    }

    public function test_destroy_deletes_own_follow_up(): void
    {
        $user = $this->actingAsUserWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);
        $followUp = FollowUp::factory()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $customer->id]);

        $this->delete(route('follow-ups.destroy', $followUp));

        $this->assertModelMissing($followUp);
    }

    public function test_destroy_returns_404_for_other_tenant_follow_up(): void
    {
        $this->actingAsUserWithTenant();
        $otherFollowUp = FollowUp::factory()->create();

        $this->delete(route('follow-ups.destroy', $otherFollowUp))->assertNotFound();
    }

    // --- complete & skip ---

    public function test_complete_marks_follow_up_as_completed(): void
    {
        $user = $this->actingAsUserWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);
        $followUp = FollowUp::factory()->pending()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $customer->id]);

        $this->patch(route('follow-ups.complete', $followUp));

        $followUp->refresh();
        $this->assertEquals('completed', $followUp->status);
        $this->assertNotNull($followUp->completed_at);
    }

    public function test_complete_returns_404_for_other_tenant_follow_up(): void
    {
        $this->actingAsUserWithTenant();
        $otherFollowUp = FollowUp::factory()->create();

        $this->patch(route('follow-ups.complete', $otherFollowUp))->assertNotFound();
    }

    public function test_skip_marks_follow_up_as_skipped(): void
    {
        $user = $this->actingAsUserWithTenant();
        $customer = Customer::factory()->create(['tenant_id' => $user->tenant_id]);
        $followUp = FollowUp::factory()->pending()->create(['tenant_id' => $user->tenant_id, 'customer_id' => $customer->id]);

        $this->patch(route('follow-ups.skip', $followUp));

        $this->assertEquals('skipped', $followUp->fresh()->status);
    }

    public function test_skip_returns_404_for_other_tenant_follow_up(): void
    {
        $this->actingAsUserWithTenant();
        $otherFollowUp = FollowUp::factory()->create();

        $this->patch(route('follow-ups.skip', $otherFollowUp))->assertNotFound();
    }
}
