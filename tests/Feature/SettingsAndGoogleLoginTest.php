<?php

namespace Tests\Feature;

use App\Models\BarbershopSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class SettingsAndGoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_barbershop_settings(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->put(route('settings.update'), [
                'name' => 'Barbearia Central',
                'address' => 'Rua das Flores, 123',
                'phone' => '1133334444',
                'whatsapp' => '5511999999999',
                'instagram' => 'barbeariacentral',
                'short_description' => 'Cuidado masculino com hora marcada.',
                'business_hours' => BarbershopSetting::defaultBusinessHours(),
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('barbershop_settings', [
            'name' => 'Barbearia Central',
            'address' => 'Rua das Flores, 123',
            'instagram' => 'barbeariacentral',
        ]);
    }

    public function test_receptionist_cannot_update_barbershop_settings(): void
    {
        $receptionist = User::factory()->create([
            'role' => User::ROLE_RECEPTIONIST,
        ]);

        $this->actingAs($receptionist)
            ->put(route('settings.update'), [
                'name' => 'Alteração indevida',
                'business_hours' => BarbershopSetting::defaultBusinessHours(),
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('barbershop_settings', 0);
    }

    public function test_closing_time_must_be_after_opening_time(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $hours = BarbershopSetting::defaultBusinessHours();
        $hours['monday']['close'] = '08:00';

        $this->actingAs($admin)
            ->from(route('settings.edit'))
            ->put(route('settings.update'), [
                'name' => 'Agenda Salão',
                'business_hours' => $hours,
            ])
            ->assertRedirect(route('settings.edit'))
            ->assertSessionHasErrors('business_hours.monday.close');

        $this->assertDatabaseCount('barbershop_settings', 0);
    }

    public function test_admin_can_upload_a_logo_and_it_is_available_in_the_sidebar(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->put(route('settings.update'), [
                'name' => 'Studio com Logo',
                'logo' => UploadedFile::fake()->image('logo.png', 300, 300),
                'business_hours' => BarbershopSetting::defaultBusinessHours(),
            ])
            ->assertSessionHasNoErrors();

        $settings = BarbershopSetting::firstOrFail();

        Storage::disk('public')->assertExists($settings->logo_path);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertSee('Studio com Logo')
            ->assertSee($settings->logo_url);
    }

    public function test_google_login_creates_a_client_user_and_profile(): void
    {
        Socialite::fake('google', (new SocialiteUser)->map([
            'id' => 'google-123',
            'name' => 'Cliente Google',
            'email' => 'cliente.google@example.com',
            'avatar' => 'https://example.com/avatar.jpg',
        ]));

        $this->get(route('google.callback'))
            ->assertRedirect(route('client.dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'cliente.google@example.com',
            'role' => User::ROLE_CLIENT,
            'google_id' => 'google-123',
        ]);
        $this->assertDatabaseHas('clients', [
            'email' => 'cliente.google@example.com',
            'name' => 'Cliente Google',
        ]);
    }

    public function test_google_login_does_not_downgrade_an_existing_admin(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'role' => User::ROLE_ADMIN,
        ]);

        Socialite::fake('google', (new SocialiteUser)->map([
            'id' => 'google-admin',
            'name' => 'Admin',
            'email' => $admin->email,
        ]));

        $this->get(route('google.callback'))
            ->assertRedirect(route('dashboard'));

        $this->assertSame(User::ROLE_ADMIN, $admin->refresh()->role);
        $this->assertSame('google-admin', $admin->google_id);
        $this->assertDatabaseCount('clients', 0);
    }
}
