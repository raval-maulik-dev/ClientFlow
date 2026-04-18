<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function actingAsUserWithTenant(): User
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $this->actingAs($user);

        return $user;
    }

    // --- show ---

    public function test_settings_page_requires_authentication(): void
    {
        $this->get(route('settings.show'))->assertRedirect(route('login'));
    }

    public function test_settings_page_loads_with_tenant_data(): void
    {
        $user = $this->actingAsUserWithTenant();
        $tenant = $user->tenant;

        $this->get(route('settings.show'))
            ->assertOk()
            ->assertSee($tenant->name)
            ->assertSee($tenant->email);
    }

    // --- update ---

    public function test_settings_update_requires_authentication(): void
    {
        $this->put(route('settings.update'), [])->assertRedirect(route('login'));
    }

    public function test_settings_update_saves_tenant_fields(): void
    {
        $user = $this->actingAsUserWithTenant();

        $this->put(route('settings.update'), [
            'name'             => 'Acme Corp',
            'email'            => 'hello@acme.com',
            'business_type'    => 'Retail',
            'business_phone'   => '+1 555 000 1234',
            'business_address' => '123 Main St, Springfield',
        ])->assertRedirect(route('settings.show'));

        $user->tenant->refresh();

        $this->assertSame('Acme Corp', $user->tenant->name);
        $this->assertSame('hello@acme.com', $user->tenant->email);
        $this->assertSame('Retail', $user->tenant->business_type);
        $this->assertSame('+1 555 000 1234', $user->tenant->business_phone);
        $this->assertSame('123 Main St, Springfield', $user->tenant->business_address);
    }

    public function test_settings_update_shows_success_flash(): void
    {
        $this->actingAsUserWithTenant();

        $this->put(route('settings.update'), [
            'name'  => 'Acme Corp',
            'email' => 'hello@acme.com',
        ])->assertRedirect(route('settings.show'));

        $this->get(route('settings.show'))->assertSee('Settings saved.');
    }

    public function test_settings_update_requires_name_and_email(): void
    {
        $this->actingAsUserWithTenant();

        $this->put(route('settings.update'), [
            'name'  => '',
            'email' => '',
        ])->assertSessionHasErrors(['name', 'email']);
    }

    public function test_settings_update_requires_valid_email(): void
    {
        $this->actingAsUserWithTenant();

        $this->put(route('settings.update'), [
            'name'  => 'Acme Corp',
            'email' => 'not-an-email',
        ])->assertSessionHasErrors(['email']);
    }

    public function test_settings_update_does_not_modify_slug(): void
    {
        $user = $this->actingAsUserWithTenant();
        $originalSlug = $user->tenant->slug;

        $this->put(route('settings.update'), [
            'name'  => 'Completely New Name',
            'email' => 'hello@acme.com',
        ]);

        $this->assertSame($originalSlug, $user->tenant->fresh()->slug);
    }
}
