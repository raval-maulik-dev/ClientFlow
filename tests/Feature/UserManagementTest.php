<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Mail\UserInvited;
use App\Models\Tenant;
use App\Models\User;
use App\Models\UserInvitation;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function ownerWithTenant(): User
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->owner()->create(['tenant_id' => $tenant->id]);
        $this->actingAs($user);

        return $user;
    }

    private function memberWithTenant(int $tenantId): User
    {
        return User::factory()->create(['tenant_id' => $tenantId, 'role' => Role::Member]);
    }

    // --- index ---

    public function test_index_requires_authentication(): void
    {
        $this->get(route('settings.users.index'))->assertRedirect(route('login'));
    }

    public function test_index_shows_team_members(): void
    {
        $owner = $this->ownerWithTenant();
        $member = $this->memberWithTenant($owner->tenant_id);

        $this->get(route('settings.users.index'))
            ->assertOk()
            ->assertSee($owner->name)
            ->assertSee($member->name);
    }

    public function test_index_only_shows_own_tenant_users(): void
    {
        $owner = $this->ownerWithTenant();
        $otherUser = User::factory()->create(['name' => 'Other Tenant User']);

        $this->get(route('settings.users.index'))
            ->assertOk()
            ->assertDontSee('Other Tenant User');
    }

    // --- invite page ---

    public function test_invite_page_is_accessible_to_owners(): void
    {
        $this->ownerWithTenant();

        $this->get(route('settings.users.invite'))->assertOk();
    }

    public function test_invite_page_is_forbidden_to_members(): void
    {
        $tenant = Tenant::factory()->create();
        $member = User::factory()->create(['tenant_id' => $tenant->id, 'role' => Role::Member]);
        $this->actingAs($member);

        $this->get(route('settings.users.invite'))->assertForbidden();
    }

    // --- send invite ---

    public function test_owner_can_send_invitation(): void
    {
        Mail::fake();

        $owner = $this->ownerWithTenant();

        $this->post(route('settings.users.send-invite'), ['email' => 'newmember@example.com'])
            ->assertRedirect(route('settings.users.index'));

        $this->assertDatabaseHas('user_invitations', [
            'tenant_id' => $owner->tenant_id,
            'email'     => 'newmember@example.com',
        ]);

        Mail::assertQueued(UserInvited::class, fn ($mail) => $mail->hasTo('newmember@example.com'));
    }

    public function test_member_cannot_send_invitation(): void
    {
        $tenant = Tenant::factory()->create();
        $member = User::factory()->create(['tenant_id' => $tenant->id, 'role' => Role::Member]);
        $this->actingAs($member);

        $this->post(route('settings.users.send-invite'), ['email' => 'someone@example.com'])
            ->assertForbidden();
    }

    public function test_invite_rejected_if_email_already_a_member(): void
    {
        $owner = $this->ownerWithTenant();
        $existing = $this->memberWithTenant($owner->tenant_id);

        $this->post(route('settings.users.send-invite'), ['email' => $existing->email])
            ->assertSessionHasErrors('email');
    }

    // --- destroy ---

    public function test_owner_can_remove_member(): void
    {
        $owner = $this->ownerWithTenant();
        $member = $this->memberWithTenant($owner->tenant_id);

        $this->delete(route('settings.users.destroy', $member))
            ->assertRedirect(route('settings.users.index'));

        $this->assertModelMissing($member);
    }

    public function test_owner_cannot_remove_themselves(): void
    {
        $owner = $this->ownerWithTenant();

        $this->delete(route('settings.users.destroy', $owner))->assertForbidden();
    }

    public function test_member_cannot_remove_users(): void
    {
        $tenant = Tenant::factory()->create();
        $member1 = User::factory()->create(['tenant_id' => $tenant->id, 'role' => Role::Member]);
        $member2 = User::factory()->create(['tenant_id' => $tenant->id, 'role' => Role::Member]);
        $this->actingAs($member1);

        $this->delete(route('settings.users.destroy', $member2))->assertForbidden();
    }

    // --- accept invitation ---

    public function test_valid_invitation_shows_accept_form(): void
    {
        $invitation = UserInvitation::factory()->create();

        $this->get(route('invitations.accept', $invitation->token))->assertOk();
    }

    public function test_expired_invitation_returns_404(): void
    {
        $invitation = UserInvitation::factory()->expired()->create();

        $this->get(route('invitations.accept', $invitation->token))->assertNotFound();
    }

    public function test_accepting_invitation_creates_user_and_logs_in(): void
    {
        $invitation = UserInvitation::factory()->create();

        $this->post(route('invitations.store', $invitation->token), [
            'name'                  => 'New Member',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email'     => $invitation->email,
            'tenant_id' => $invitation->tenant_id,
            'role'      => Role::Member->value,
        ]);

        $this->assertNotNull($invitation->fresh()->accepted_at);
    }

    public function test_already_accepted_invitation_returns_404(): void
    {
        $invitation = UserInvitation::factory()->accepted()->create();

        $this->get(route('invitations.accept', $invitation->token))->assertNotFound();
    }

    public function test_accepting_invitation_fails_when_email_already_registered(): void
    {
        $invitation = UserInvitation::factory()->create();

        User::factory()->create(['email' => $invitation->email]);

        $this->post(route('invitations.store', $invitation->token), [
            'name'                  => 'New Member',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertNull($invitation->fresh()->accepted_at);
    }
}
