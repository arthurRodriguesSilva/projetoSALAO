<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Professional;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalonManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_the_dashboard(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard');
    }

    public function test_appointment_end_time_must_be_after_start_time(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);
        [$client, $professional, $service] = $this->createSchedulingData();

        $this->actingAs($user)
            ->from('/appointments/create')
            ->post('/appointments', [
                'client_id' => $client->id,
                'professional_id' => $professional->id,
                'service_id' => $service->id,
                'appointment_date' => today()->addDay()->toDateString(),
                'start_time' => '10:00',
                'end_time' => '09:00',
            ])
            ->assertRedirect('/appointments/create')
            ->assertSessionHasErrors('end_time');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_professional_cannot_receive_overlapping_appointments(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);
        [$client, $professional, $service] = $this->createSchedulingData();
        $date = today()->addDay()->toDateString();

        Appointment::create([
            'client_id' => $client->id,
            'professional_id' => $professional->id,
            'service_id' => $service->id,
            'appointment_date' => $date,
            'start_time' => '10:00',
            'end_time' => '11:00',
            'status' => Appointment::STATUS_SCHEDULED,
        ]);

        $this->actingAs($user)
            ->from('/appointments/create')
            ->post('/appointments', [
                'client_id' => $client->id,
                'professional_id' => $professional->id,
                'service_id' => $service->id,
                'appointment_date' => $date,
                'start_time' => '10:30',
                'end_time' => '11:30',
            ])
            ->assertRedirect('/appointments/create')
            ->assertSessionHas('error');

        $this->assertDatabaseCount('appointments', 1);
    }

    public function test_canceled_appointment_releases_its_time_slot(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);
        [$client, $professional, $service] = $this->createSchedulingData();
        $date = today()->addDay()->toDateString();

        Appointment::create([
            'client_id' => $client->id,
            'professional_id' => $professional->id,
            'service_id' => $service->id,
            'appointment_date' => $date,
            'start_time' => '10:00',
            'end_time' => '11:00',
            'status' => Appointment::STATUS_CANCELED,
        ]);

        $this->actingAs($user)
            ->post('/appointments', [
                'client_id' => $client->id,
                'professional_id' => $professional->id,
                'service_id' => $service->id,
                'appointment_date' => $date,
                'start_time' => '10:00',
                'end_time' => '11:00',
            ])
            ->assertRedirect('/appointments');

        $this->assertDatabaseCount('appointments', 2);
    }

    public function test_status_changes_require_patch_and_follow_valid_transitions(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);
        [$client, $professional, $service] = $this->createSchedulingData();

        $appointment = Appointment::create([
            'client_id' => $client->id,
            'professional_id' => $professional->id,
            'service_id' => $service->id,
            'appointment_date' => today()->addDay()->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'status' => Appointment::STATUS_SCHEDULED,
        ]);

        $this->actingAs($user)
            ->get("/appointments/{$appointment->id}/confirm")
            ->assertMethodNotAllowed();

        $this->actingAs($user)
            ->patch("/appointments/{$appointment->id}/confirm")
            ->assertSessionHas('success');

        $this->assertSame(
            Appointment::STATUS_CONFIRMED,
            $appointment->refresh()->status
        );

        $this->actingAs($user)
            ->patch("/appointments/{$appointment->id}/done")
            ->assertSessionHas('success');

        $this->assertSame(Appointment::STATUS_DONE, $appointment->refresh()->status);
    }

    private function createSchedulingData(): array
    {
        $client = Client::create([
            'name' => 'Cliente Teste',
            'phone' => '11999999999',
            'active' => true,
        ]);

        $professional = Professional::create([
            'name' => 'Profissional Teste',
            'phone' => '11988888888',
            'specialty' => 'Cabelo',
            'commission_percentage' => 30,
            'active' => true,
        ]);

        $service = Service::create([
            'name' => 'Corte',
            'price' => 50,
            'duration' => 60,
            'active' => true,
        ]);

        return [$client, $professional, $service];
    }
}
