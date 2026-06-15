<?php

namespace App\Jobs;

use App\Mail\AppointmentConfirmationMail;
use App\Models\Appointment;
use App\Models\BarbershopSetting;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendAppointmentConfirmationEmail implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public int $appointmentId) {}

    public function backoff(): array
    {
        return [60, 300, 900];
    }

    public function handle(): void
    {
        $appointment = Appointment::with([
            'client.user',
            'professional',
            'service',
        ])->find($this->appointmentId);

        if (! $appointment || $appointment->confirmation_email_sent_at) {
            return;
        }

        $email = $appointment->client?->email ?: $appointment->client?->user?->email;

        if (! $email) {
            $appointment->update(['email_error' => 'Cliente sem e-mail cadastrado.']);
            Log::warning('Confirmação por e-mail ignorada: cliente sem e-mail.', [
                'appointment_id' => $this->appointmentId,
            ]);

            return;
        }

        try {
            Mail::to($email)->send(new AppointmentConfirmationMail(
                $appointment,
                BarbershopSetting::current()
            ));

            $appointment->update([
                'confirmation_email_sent_at' => now(),
                'email_error' => null,
            ]);
        } catch (Throwable $exception) {
            $appointment->update(['email_error' => $exception->getMessage()]);

            Log::error('Falha ao enviar confirmação por e-mail.', [
                'appointment_id' => $this->appointmentId,
                'exception' => $exception,
            ]);

            throw $exception;
        }
    }

    public function failed(Throwable $exception): void
    {
        Appointment::whereKey($this->appointmentId)->update([
            'email_error' => $exception->getMessage(),
        ]);
    }
}
