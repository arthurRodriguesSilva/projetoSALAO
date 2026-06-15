<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Professional;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdvancedAgendaAndReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_visual_agenda_and_filter_it(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        [$appointment, $professional] = $this->scenario();

        $this->actingAs($admin)
            ->get(route('agenda', [
                'view' => 'professional',
                'date' => $appointment->appointment_date->toDateString(),
                'professional_id' => $professional->id,
                'status' => Appointment::STATUS_CONFIRMED,
            ]))
            ->assertOk()
            ->assertSee('Agenda visual')
            ->assertSee($appointment->client->name)
            ->assertSee($appointment->service->name);
    }

    public function test_admin_can_filter_reports_and_export_csv(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        [$appointment] = $this->scenario();
        $filters = [
            'start_date' => $appointment->appointment_date->toDateString(),
            'end_date' => $appointment->appointment_date->toDateString(),
            'status' => Appointment::STATUS_CONFIRMED,
        ];

        $this->actingAs($admin)
            ->get(route('reports.index', $filters))
            ->assertOk()
            ->assertSee('Relatorios')
            ->assertSee($appointment->client->name);

        $this->actingAs($admin)
            ->get(route('reports.csv', $filters))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->assertDownload();
    }

    public function test_professional_only_accesses_own_performance_area(): void
    {
        $professionalUser = User::factory()->create(['role' => User::ROLE_PROFESSIONAL]);
        [, $professional] = $this->scenario($professionalUser);
        $otherProfessional = Professional::create([
            'name' => 'Outro profissional',
            'phone' => '11988887777',
            'specialty' => 'Barba',
            'commission_percentage' => 30,
            'active' => true,
        ]);

        $this->actingAs($professionalUser)
            ->get(route('professional.performance'))
            ->assertOk()
            ->assertSee($professional->name);

        $this->actingAs($professionalUser)
            ->get(route('professionals.performance', $otherProfessional))
            ->assertForbidden();

        $this->actingAs($professionalUser)
            ->get(route('reports.index'))
            ->assertForbidden();
    }

    public function test_admin_can_open_any_professional_performance(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        [, $professional] = $this->scenario();

        $this->actingAs($admin)
            ->get(route('professionals.performance', $professional))
            ->assertOk()
            ->assertSee('Desempenho da equipe')
            ->assertSee($professional->name);
    }

    private function scenario(?User $professionalUser = null): array
    {
        $client = Client::create([
            'name' => 'Cliente Relatorio',
            'phone' => '11999999999',
            'active' => true,
        ]);
        $professional = Professional::create([
            'user_id' => $professionalUser?->id,
            'name' => 'Profissional Relatorio',
            'phone' => '11988888888',
            'specialty' => 'Cabelo',
            'commission_percentage' => 30,
            'active' => true,
        ]);
        $service = Service::create([
            'name' => 'Corte Premium',
            'price' => 80,
            'duration' => 60,
            'active' => true,
        ]);
        $appointment = Appointment::create([
            'client_id' => $client->id,
            'professional_id' => $professional->id,
            'service_id' => $service->id,
            'price' => 80,
            'appointment_date' => today()->addDay(),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'status' => Appointment::STATUS_CONFIRMED,
        ]);

        return [$appointment->load(['client', 'professional', 'service']), $professional];
    }
}
