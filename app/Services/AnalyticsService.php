<?php

namespace App\Services;

use App\Models\Appointment;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

class AnalyticsService
{
    /**
     * Resume um conjunto de agendamentos sem depender de nomes de status
     * diferentes dos que ja existem no sistema.
     */
    public function metrics(Collection $appointments): array
    {
        $finished = $appointments->where('status', Appointment::STATUS_DONE);
        $canceled = $appointments->where('status', Appointment::STATUS_CANCELED);
        $decided = $finished->count() + $canceled->count();
        $revenue = (float) $finished->sum(fn (Appointment $appointment) => $this->price($appointment));

        return [
            'total' => $appointments->count(),
            'scheduled' => $appointments->where('status', Appointment::STATUS_SCHEDULED)->count(),
            'confirmed' => $appointments->where('status', Appointment::STATUS_CONFIRMED)->count(),
            'canceled' => $canceled->count(),
            'done' => $finished->count(),
            'revenue' => $revenue,
            'average_ticket' => $finished->isNotEmpty() ? $revenue / $finished->count() : 0,
            'cancellation_rate' => $appointments->isNotEmpty()
                ? round(($canceled->count() / $appointments->count()) * 100, 1)
                : 0,
            'attendance_rate' => $decided > 0
                ? round(($finished->count() / $decided) * 100, 1)
                : 0,
            'unique_clients' => $appointments->pluck('client_id')->unique()->count(),
        ];
    }

    public function dailySeries(
        Collection $appointments,
        CarbonImmutable $start,
        CarbonImmutable $end
    ): array {
        $byDate = $appointments->groupBy(
            fn (Appointment $appointment) => $appointment->appointment_date->format('Y-m-d')
        );

        $labels = [];
        $counts = [];
        $revenue = [];

        for ($date = $start; $date->lte($end); $date = $date->addDay()) {
            $items = $byDate->get($date->format('Y-m-d'), collect());
            $labels[] = $date->locale('pt_BR')->translatedFormat('d/m');
            $counts[] = $items->count();
            $revenue[] = round((float) $items
                ->where('status', Appointment::STATUS_DONE)
                ->sum(fn (Appointment $appointment) => $this->price($appointment)), 2);
        }

        return compact('labels', 'counts', 'revenue');
    }

    public function statusSeries(Collection $appointments): array
    {
        return [
            'labels' => ['Pendentes', 'Confirmados', 'Finalizados', 'Cancelados'],
            'values' => [
                $appointments->where('status', Appointment::STATUS_SCHEDULED)->count(),
                $appointments->where('status', Appointment::STATUS_CONFIRMED)->count(),
                $appointments->where('status', Appointment::STATUS_DONE)->count(),
                $appointments->where('status', Appointment::STATUS_CANCELED)->count(),
            ],
        ];
    }

    public function serviceRanking(Collection $appointments, int $limit = 6): array
    {
        $ranking = $appointments
            ->where('status', Appointment::STATUS_DONE)
            ->groupBy('service_id')
            ->map(function (Collection $items): array {
                $service = $items->first()?->service;

                return [
                    'label' => $service?->name ?? 'Servico removido',
                    'value' => $items->count(),
                ];
            })
            ->sortByDesc('value')
            ->take($limit)
            ->values();

        return [
            'labels' => $ranking->pluck('label')->all(),
            'values' => $ranking->pluck('value')->all(),
        ];
    }

    public function hourRanking(Collection $appointments, int $limit = 8): array
    {
        $ranking = $appointments
            ->where('status', '!=', Appointment::STATUS_CANCELED)
            ->countBy(fn (Appointment $appointment) => substr((string) $appointment->start_time, 0, 5))
            ->sortDesc()
            ->take($limit);

        return [
            'labels' => $ranking->keys()->all(),
            'values' => $ranking->values()->all(),
        ];
    }

    public function professionalRanking(Collection $appointments, int $limit = 6): array
    {
        $ranking = $appointments
            ->where('status', Appointment::STATUS_DONE)
            ->groupBy('professional_id')
            ->map(function (Collection $items): array {
                $professional = $items->first()?->professional;

                return [
                    'label' => $professional?->name ?? 'Profissional removido',
                    'appointments' => $items->count(),
                    'revenue' => round((float) $items->sum(
                        fn (Appointment $appointment) => $this->price($appointment)
                    ), 2),
                ];
            })
            ->sortByDesc('revenue')
            ->take($limit)
            ->values();

        return [
            'labels' => $ranking->pluck('label')->all(),
            'appointments' => $ranking->pluck('appointments')->all(),
            'revenue' => $ranking->pluck('revenue')->all(),
        ];
    }

    public function loadAppointments(
        CarbonImmutable $start,
        CarbonImmutable $end,
        ?int $professionalId = null
    ): EloquentCollection {
        return Appointment::query()
            ->with(['client', 'professional', 'service'])
            ->whereBetween('appointment_date', [$start->toDateString(), $end->toDateString()])
            ->when($professionalId, fn ($query) => $query->where('professional_id', $professionalId))
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->get();
    }

    private function price(Appointment $appointment): float
    {
        return (float) ($appointment->price ?? $appointment->service?->price ?? 0);
    }
}
