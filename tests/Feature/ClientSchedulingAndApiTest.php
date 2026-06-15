<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\BarbershopSetting;
use App\Models\Client;
use App\Models\Professional;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientSchedulingAndApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_apis_return_active_catalog_and_barbershop_data(): void
    {
        Service::create([
            'name' => 'Corte premium',
            'description' => 'Corte e finalização',
            'price' => 75,
            'duration' => 60,
            'active' => true,
        ]);
        Service::create([
            'name' => 'Serviço inativo',
            'price' => 10,
            'duration' => 30,
            'active' => false,
        ]);
        Professional::create([
            'name' => 'Ana',
            'phone' => '11999999999',
            'specialty' => 'Cabelo',
            'commission_percentage' => 30,
            'active' => true,
        ]);
        BarbershopSetting::create([
            'name' => 'Studio Agenda',
            'address' => 'Avenida Paulista, 1000, São Paulo - SP',
            'business_hours' => BarbershopSetting::defaultBusinessHours(),
        ]);

        $this->getJson('/api/services')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Corte premium');

        $this->getJson('/api/professionals')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Ana');

        $this->getJson('/api/barbershop')
            ->assertOk()
            ->assertJsonPath('data.name', 'Studio Agenda')
            ->assertJsonPath(
                'data.directions_url',
                'https://www.google.com/maps/search/?api=1&query='
                    .rawurlencode('Avenida Paulista, 1000, São Paulo - SP')
            );
    }

    public function test_client_can_query_available_time_and_create_appointment(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_CLIENT]);
        $client = Client::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '11999999999',
            'active' => true,
        ]);
        $professional = Professional::create([
            'name' => 'Carlos',
            'phone' => '11988888888',
            'specialty' => 'Barba',
            'commission_percentage' => 30,
            'active' => true,
        ]);
        $service = Service::create([
            'name' => 'Barba',
            'price' => 40,
            'duration' => 30,
            'active' => true,
        ]);
        BarbershopSetting::create([
            'name' => 'Agenda Salão',
            'business_hours' => BarbershopSetting::defaultBusinessHours(),
        ]);
        $date = today()->next(Carbon::MONDAY)->toDateString();

        $this->getJson('/api/appointments/available-times?'.http_build_query([
            'professional_id' => $professional->id,
            'service_id' => $service->id,
            'date' => $date,
        ]))
            ->assertOk()
            ->assertJsonPath('data.0.start', '09:00')
            ->assertJsonPath('data.0.end', '09:30');

        $this->actingAs($user)
            ->post(route('client.appointments.store'), [
                'professional_id' => $professional->id,
                'service_id' => $service->id,
                'appointment_date' => $date,
                'start_time' => '09:00',
                'notes' => 'Primeira visita',
            ])
            ->assertRedirect(route('client.appointments.show', 1))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('appointments', [
            'client_id' => $client->id,
            'professional_id' => $professional->id,
            'service_id' => $service->id,
            'price' => '40.00',
            'status' => Appointment::STATUS_SCHEDULED,
            'start_time' => '09:00',
            'end_time' => '09:30',
        ]);
    }

    public function test_occupied_time_is_removed_from_available_times(): void
    {
        $client = Client::create([
            'name' => 'Cliente',
            'phone' => '11999999999',
            'active' => true,
        ]);
        $professional = Professional::create([
            'name' => 'Carlos',
            'phone' => '11988888888',
            'specialty' => 'Barba',
            'commission_percentage' => 30,
            'active' => true,
        ]);
        $service = Service::create([
            'name' => 'Barba',
            'price' => 40,
            'duration' => 30,
            'active' => true,
        ]);
        $date = today()->next(Carbon::MONDAY)->toDateString();

        Appointment::create([
            'client_id' => $client->id,
            'professional_id' => $professional->id,
            'service_id' => $service->id,
            'appointment_date' => $date,
            'start_time' => '09:00',
            'end_time' => '09:30',
            'status' => Appointment::STATUS_CONFIRMED,
        ]);

        $this->getJson('/api/appointments/available-times?'.http_build_query([
            'professional_id' => $professional->id,
            'service_id' => $service->id,
            'date' => $date,
        ]))
            ->assertOk()
            ->assertJsonMissing(['start' => '09:00'])
            ->assertJsonFragment(['start' => '09:30']);
    }
}
