<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Professional;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_management_and_other_roles_cannot(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $receptionist = User::factory()->create(['role' => User::ROLE_RECEPTIONIST]);
        $professional = User::factory()->create(['role' => User::ROLE_PROFESSIONAL]);
        $client = User::factory()->create(['role' => User::ROLE_CLIENT]);

        $this->actingAs($admin)->get(route('settings.edit'))->assertOk();
        $this->actingAs($admin)->get(route('users.index'))->assertOk();

        foreach ([$receptionist, $professional, $client] as $user) {
            $this->actingAs($user)->get(route('settings.edit'))->assertForbidden();
            $this->actingAs($user)->get(route('users.index'))->assertForbidden();
        }
    }

    public function test_admin_can_create_a_client_user_with_linked_profile(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'name' => 'Novo cliente',
                'email' => 'novo.cliente@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
                'role' => User::ROLE_CLIENT,
            ])
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $user = User::where('email', 'novo.cliente@example.com')->firstOrFail();

        $this->assertSame(User::ROLE_CLIENT, $user->role);
        $this->assertDatabaseHas('clients', [
            'user_id' => $user->id,
            'email' => $user->email,
        ]);
    }

    public function test_receptionist_can_manage_agenda_but_not_delete_important_data(): void
    {
        $receptionist = User::factory()->create(['role' => User::ROLE_RECEPTIONIST]);
        $client = Client::create([
            'name' => 'Cliente da recepção',
            'phone' => '11999999999',
            'active' => true,
        ]);

        $this->actingAs($receptionist)->get(route('agenda'))->assertOk();
        $this->actingAs($receptionist)->get(route('clients.create'))->assertOk();
        $this->actingAs($receptionist)
            ->delete(route('clients.destroy', $client))
            ->assertForbidden();
    }

    public function test_sidebar_only_shows_links_allowed_for_the_current_role(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $receptionist = User::factory()->create(['role' => User::ROLE_RECEPTIONIST]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertSee('Usuários')
            ->assertSee('Meu salão');

        $this->actingAs($receptionist)
            ->get(route('agenda'))
            ->assertDontSee('Usuários')
            ->assertDontSee('Meu salão')
            ->assertDontSee('Excluir este cliente?');
    }

    public function test_professional_can_only_change_appointments_from_own_agenda(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_PROFESSIONAL]);
        $ownProfessional = $this->createProfessional($user, 'Profissional conectado');
        $otherProfessional = $this->createProfessional(null, 'Outro profissional');
        [$client, $service] = $this->createClientAndService();

        $ownAppointment = $this->createAppointment($client, $ownProfessional, $service);
        $otherAppointment = $this->createAppointment($client, $otherProfessional, $service);

        $this->actingAs($user)
            ->patch(route('professional.appointments.confirm', $ownAppointment))
            ->assertSessionHas('success');

        $this->assertSame(
            Appointment::STATUS_CONFIRMED,
            $ownAppointment->refresh()->status
        );

        $this->actingAs($user)
            ->patch(route('professional.appointments.confirm', $otherAppointment))
            ->assertForbidden();

        $this->actingAs($user)->get(route('dashboard'))->assertForbidden();
    }

    public function test_client_can_only_cancel_own_appointment(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_CLIENT]);
        $ownClient = Client::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '11999999999',
            'active' => true,
        ]);
        $otherClient = Client::create([
            'name' => 'Outro cliente',
            'phone' => '11988888888',
            'active' => true,
        ]);
        $professional = $this->createProfessional(null, 'Profissional');
        $service = $this->createService();

        $ownAppointment = $this->createAppointment($ownClient, $professional, $service);
        $otherAppointment = $this->createAppointment($otherClient, $professional, $service);

        $this->actingAs($user)
            ->patch(route('client.appointments.cancel', $ownAppointment))
            ->assertSessionHas('success');

        $this->assertSame(
            Appointment::STATUS_CANCELED,
            $ownAppointment->refresh()->status
        );

        $this->actingAs($user)
            ->patch(route('client.appointments.cancel', $otherAppointment))
            ->assertForbidden();
    }

    private function createProfessional(?User $user, string $name): Professional
    {
        return Professional::create([
            'user_id' => $user?->id,
            'name' => $name,
            'phone' => '11977777777',
            'specialty' => 'Cabelo',
            'commission_percentage' => 30,
            'active' => true,
        ]);
    }

    private function createClientAndService(): array
    {
        $client = Client::create([
            'name' => 'Cliente',
            'phone' => '11966666666',
            'active' => true,
        ]);

        return [$client, $this->createService()];
    }

    private function createService(): Service
    {
        return Service::create([
            'name' => 'Corte',
            'price' => 50,
            'duration' => 60,
            'active' => true,
        ]);
    }

    private function createAppointment(
        Client $client,
        Professional $professional,
        Service $service
    ): Appointment {
        return Appointment::create([
            'client_id' => $client->id,
            'professional_id' => $professional->id,
            'service_id' => $service->id,
            'appointment_date' => today()->addWeek(),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'status' => Appointment::STATUS_SCHEDULED,
        ]);
    }
}
