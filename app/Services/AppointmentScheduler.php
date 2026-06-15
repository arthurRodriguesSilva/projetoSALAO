<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\BarbershopSetting;
use App\Models\Professional;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AppointmentScheduler
{
    public function create(array $data): Appointment
    {
        return DB::transaction(function () use ($data) {
            Professional::whereKey($data['professional_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $service = Service::findOrFail($data['service_id']);

            if ($this->hasConflict(
                (int) $data['professional_id'],
                $data['appointment_date'],
                $data['start_time'],
                $data['end_time']
            )) {
                throw new RuntimeException('Esse horário já está ocupado.');
            }

            // O preço vem do banco, nunca do formulário enviado pelo cliente.
            $data['price'] = $service->price;

            return Appointment::create($data);
        });
    }

    public function hasConflict(
        int $professionalId,
        string $date,
        string $startTime,
        string $endTime
    ): bool {
        return $this->appointmentsFor($professionalId, $date)
            ->contains(fn (Appointment $appointment) => $this->overlaps(
                $startTime,
                $endTime,
                (string) $appointment->start_time,
                (string) $appointment->end_time
            ));
    }

    public function availableTimes(int $professionalId, string $date, int $serviceId): array
    {
        $service = Service::where('active', true)->findOrFail($serviceId);
        $day = strtolower(Carbon::parse($date)->englishDayOfWeek);
        $settings = BarbershopSetting::current();
        $businessHours = array_replace(
            BarbershopSetting::defaultBusinessHours(),
            $settings->business_hours ?? []
        );
        $hours = $businessHours[$day] ?? null;

        if (! $hours || ($hours['closed'] ?? false)) {
            return [];
        }

        $cursor = Carbon::parse($date.' '.$hours['open']);
        $closing = Carbon::parse($date.' '.$hours['close']);
        $appointments = $this->appointmentsFor($professionalId, $date);
        $available = [];

        while ($cursor->copy()->addMinutes($service->duration)->lte($closing)) {
            $end = $cursor->copy()->addMinutes($service->duration);
            $startTime = $cursor->format('H:i');
            $endTime = $end->format('H:i');
            $busy = $appointments->contains(fn (Appointment $appointment) => $this->overlaps(
                $startTime,
                $endTime,
                (string) $appointment->start_time,
                (string) $appointment->end_time
            ));

            if (! $cursor->isPast() && ! $busy) {
                $available[] = [
                    'start' => $startTime,
                    'end' => $endTime,
                    'label' => $startTime.' - '.$endTime,
                ];
            }

            $cursor->addMinutes(30);
        }

        return $available;
    }

    private function appointmentsFor(int $professionalId, string $date): Collection
    {
        return Appointment::where('professional_id', $professionalId)
            ->whereDate('appointment_date', $date)
            ->where('status', '!=', Appointment::STATUS_CANCELED)
            ->get(['start_time', 'end_time']);
    }

    private function overlaps(string $startA, string $endA, string $startB, string $endB): bool
    {
        return substr($startA, 0, 5) < substr($endB, 0, 5)
            && substr($endA, 0, 5) > substr($startB, 0, 5);
    }
}
