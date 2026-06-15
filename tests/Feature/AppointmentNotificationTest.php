<?php

namespace Tests\Feature;

use App\Jobs\SendAppointmentConfirmationEmail;
use App\Jobs\SendAppointmentConfirmationWhatsApp;
use App\Jobs\SendAppointmentReminderWhatsApp;
use App\Mail\AppointmentConfirmationMail;
use App\Models\Appointment;
use App\Models\BarbershopSetting;
use App\Models\Client;
use App\Models\Professional;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class AppointmentNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_client_booking_queues_confirmation_channels_and_saves_service_price(): void
    {
        Queue::fake();
        [$user, $client, $professional, $service] = $this->createScenario();
        $date = today()->next(Carbon::MONDAY)->toDateString();

        $response = $this->actingAs($user)->post(route('client.appointments.store'), [
            'professional_id' => $professional->id,
            'service_id' => $service->id,
            'appointment_date' => $date,
            'start_time' => '09:00',
            'phone' => '(11) 99999-9999',
        ]);

        $appointment = Appointment::firstOrFail();

        $response->assertRedirect(route('client.appointments.show', $appointment));
        $this->assertSame('65.00', $appointment->price);
        $this->assertSame('(11) 99999-9999', $client->refresh()->phone);

        Queue::assertPushed(
            SendAppointmentConfirmationEmail::class,
            fn ($job) => $job->appointmentId === $appointment->id
        );
        Queue::assertPushed(
            SendAppointmentConfirmationWhatsApp::class,
            fn ($job) => $job->appointmentId === $appointment->id
        );
    }

    public function test_confirmation_jobs_record_success_without_exposing_credentials(): void
    {
        Mail::fake();
        config(['services.whatsapp.provider' => 'log']);
        [, , , , $appointment] = $this->createScenario(withAppointment: true);

        app()->call([new SendAppointmentConfirmationEmail($appointment->id), 'handle']);
        app()->call([new SendAppointmentConfirmationWhatsApp($appointment->id), 'handle']);

        Mail::assertSent(
            AppointmentConfirmationMail::class,
            fn ($mail) => $mail->appointment->is($appointment)
        );

        $appointment->refresh();
        $this->assertNotNull($appointment->confirmation_email_sent_at);
        $this->assertNotNull($appointment->confirmation_whatsapp_sent_at);
        $this->assertNull($appointment->email_error);
        $this->assertNull($appointment->whatsapp_error);
    }

    public function test_scheduler_queues_one_reminder_for_appointment_in_one_hour(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-15 09:00:00'));
        Queue::fake();
        [, , , , $appointment] = $this->createScenario(
            withAppointment: true,
            appointmentDate: '2026-06-15',
            appointmentTime: '10:00'
        );

        $this->assertSame(0, Artisan::call('appointments:send-reminders'));
        $this->assertSame(0, Artisan::call('appointments:send-reminders'));

        Queue::assertPushed(
            SendAppointmentReminderWhatsApp::class,
            1
        );
        $this->assertNotNull($appointment->refresh()->reminder_queued_at);
    }

    public function test_client_cannot_open_another_clients_appointment(): void
    {
        [$user] = $this->createScenario();
        [, , , , $otherAppointment] = $this->createScenario(
            withAppointment: true,
            email: 'outro@example.com'
        );

        $this->actingAs($user)
            ->get(route('client.appointments.show', $otherAppointment))
            ->assertForbidden();
    }

    private function createScenario(
        bool $withAppointment = false,
        ?string $appointmentDate = null,
        string $appointmentTime = '10:00',
        string $email = 'cliente@example.com'
    ): array {
        $user = User::factory()->create([
            'email' => $email,
            'role' => User::ROLE_CLIENT,
        ]);
        $client = Client::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '11999999999',
            'active' => true,
        ]);
        $professional = Professional::create([
            'name' => 'Carlos',
            'phone' => '11888888888',
            'specialty' => 'Cabelo e barba',
            'commission_percentage' => 30,
            'active' => true,
        ]);
        $service = Service::create([
            'name' => 'Corte premium',
            'price' => 65,
            'duration' => 60,
            'active' => true,
        ]);
        BarbershopSetting::firstOrCreate(
            ['name' => 'Agenda Salão'],
            ['business_hours' => BarbershopSetting::defaultBusinessHours()]
        );

        $appointment = null;

        if ($withAppointment) {
            $appointment = Appointment::create([
                'client_id' => $client->id,
                'professional_id' => $professional->id,
                'service_id' => $service->id,
                'price' => $service->price,
                'appointment_date' => $appointmentDate ?: today()->addDay()->toDateString(),
                'start_time' => $appointmentTime,
                'end_time' => Carbon::parse($appointmentTime)->addHour()->format('H:i'),
                'status' => Appointment::STATUS_CONFIRMED,
            ]);
        }

        return [$user, $client, $professional, $service, $appointment];
    }
}
