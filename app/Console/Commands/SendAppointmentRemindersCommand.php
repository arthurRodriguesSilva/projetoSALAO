<?php

namespace App\Console\Commands;

use App\Jobs\SendAppointmentReminderWhatsApp;
use App\Models\Appointment;
use Illuminate\Console\Command;
use Throwable;

class SendAppointmentRemindersCommand extends Command
{
    protected $signature = 'appointments:send-reminders
        {--appointment= : ID de um agendamento específico}
        {--force : Reenvia o agendamento informado mesmo fora da janela de uma hora}';

    protected $description = 'Coloca na fila os lembretes de WhatsApp dos próximos atendimentos';

    public function handle(): int
    {
        $appointmentId = $this->option('appointment');
        $force = (bool) $this->option('force');

        if ($force && ! $appointmentId) {
            $this->error('Use --force junto com --appointment=ID.');

            return self::FAILURE;
        }

        $now = now();
        $windowStart = $now->copy()->addMinutes(55);
        $windowEnd = $now->copy()->addMinutes(65);
        $queued = 0;

        $query = Appointment::query()
            ->whereIn('status', [
                Appointment::STATUS_SCHEDULED,
                Appointment::STATUS_CONFIRMED,
            ]);

        if ($appointmentId) {
            $query->whereKey($appointmentId);
        } else {
            $query
                ->whereDate('appointment_date', '>=', $windowStart->toDateString())
                ->whereDate('appointment_date', '<=', $windowEnd->toDateString())
                ->whereNull('reminder_sent_at')
                ->whereNull('reminder_queued_at');
        }

        $query->orderBy('id')->chunkById(100, function ($appointments) use (
            $force,
            $windowStart,
            $windowEnd,
            &$queued
        ): void {
            foreach ($appointments as $appointment) {
                if (! $force && ! $appointment->scheduledAt()->between(
                    $windowStart,
                    $windowEnd,
                    true
                )) {
                    continue;
                }

                if ($force) {
                    $appointment->update([
                        'reminder_queued_at' => null,
                        'reminder_sent_at' => null,
                        'reminder_error' => null,
                    ]);
                }

                $claimed = Appointment::whereKey($appointment->id)
                    ->whereNull('reminder_sent_at')
                    ->whereNull('reminder_queued_at')
                    ->update([
                        'reminder_queued_at' => now(),
                        'reminder_error' => null,
                    ]);

                if (! $claimed) {
                    continue;
                }

                try {
                    SendAppointmentReminderWhatsApp::dispatch($appointment->id);
                    $queued++;
                } catch (Throwable $exception) {
                    Appointment::whereKey($appointment->id)->update([
                        'reminder_queued_at' => null,
                        'reminder_error' => $exception->getMessage(),
                    ]);
                    report($exception);
                }
            }
        });

        $this->info("{$queued} lembrete(s) colocado(s) na fila.");

        return self::SUCCESS;
    }
}
