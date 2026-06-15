<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Models\BarbershopSetting;
use App\Services\AppointmentNotificationContent;
use App\Services\WhatsAppService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendAppointmentReminderWhatsApp implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public int $appointmentId) {}

    public function backoff(): array
    {
        return [60, 180, 300];
    }

    public function handle(
        WhatsAppService $whatsApp,
        AppointmentNotificationContent $content
    ): void {
        $appointment = Appointment::with([
            'client',
            'professional',
            'service',
        ])->find($this->appointmentId);

        if (! $appointment || $appointment->reminder_sent_at) {
            return;
        }

        try {
            $settings = BarbershopSetting::current();
            $sent = $whatsApp->send(
                (string) $appointment->client?->phone,
                $content->reminder($appointment, $settings),
                config('services.whatsapp.reminder_template'),
                $content->reminderTemplateParameters($appointment, $settings)
            );

            $appointment->update([
                'reminder_sent_at' => $sent ? now() : null,
                'reminder_error' => $sent ? null : 'Provedor de WhatsApp desativado.',
            ]);
        } catch (Throwable $exception) {
            $appointment->update(['reminder_error' => $exception->getMessage()]);

            Log::error('Falha ao enviar lembrete por WhatsApp.', [
                'appointment_id' => $this->appointmentId,
                'exception' => $exception,
            ]);

            throw $exception;
        }
    }

    public function failed(Throwable $exception): void
    {
        Appointment::whereKey($this->appointmentId)->update([
            'reminder_error' => $exception->getMessage(),
        ]);
    }
}
