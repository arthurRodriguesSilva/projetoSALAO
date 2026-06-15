<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\BarbershopSetting;
use App\Models\Professional;
use App\Models\Service;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date'],
            'view' => ['nullable', Rule::in(['day', 'week', 'professional'])],
            'professional_id' => ['nullable', 'integer', Rule::exists('professionals', 'id')],
            'service_id' => ['nullable', 'integer', Rule::exists('services', 'id')],
            'status' => ['nullable', Rule::in([
                Appointment::STATUS_SCHEDULED,
                Appointment::STATUS_CONFIRMED,
                Appointment::STATUS_CANCELED,
                Appointment::STATUS_DONE,
            ])],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $selectedDate = CarbonImmutable::parse($validated['date'] ?? today()->toDateString());
        $viewMode = $validated['view'] ?? 'week';
        $professionals = Professional::query()->where('active', true)->orderBy('name')->get();
        $services = Service::query()->where('active', true)->orderBy('name')->get();
        $selectedProfessionalId = isset($validated['professional_id'])
            ? (int) $validated['professional_id']
            : null;

        if (in_array($viewMode, ['week', 'professional'], true) && ! $selectedProfessionalId) {
            $selectedProfessionalId = $professionals->first()?->id;
        }

        [$periodStart, $periodEnd] = $viewMode === 'day'
            ? [$selectedDate->startOfDay(), $selectedDate->endOfDay()]
            : [
                $selectedDate->startOfWeek(CarbonInterface::MONDAY),
                $selectedDate->endOfWeek(CarbonInterface::SUNDAY),
            ];

        $appointments = Appointment::query()
            ->with(['client', 'professional', 'service'])
            ->whereBetween('appointment_date', [
                $periodStart->toDateString(),
                $periodEnd->toDateString(),
            ])
            ->when($selectedProfessionalId, fn ($query) => $query
                ->where('professional_id', $selectedProfessionalId))
            ->when($validated['service_id'] ?? null, fn ($query, $serviceId) => $query
                ->where('service_id', $serviceId))
            ->when($validated['status'] ?? null, fn ($query, $status) => $query
                ->where('status', $status))
            ->when($validated['search'] ?? null, function ($query, $search) {
                $query->where(function ($nested) use ($search) {
                    $nested
                        ->whereHas('client', fn ($client) => $client->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('professional', fn ($professional) => $professional->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('service', fn ($service) => $service->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->get();

        $columns = $this->columns(
            $viewMode,
            $periodStart,
            $periodEnd,
            $professionals,
            $selectedProfessionalId
        );
        [$slots, $openingMinutes, $closingMinutes] = $this->slots();
        $cards = $this->cards(
            $appointments,
            $columns,
            $viewMode,
            $openingMinutes,
            $closingMinutes,
            count($slots)
        );
        $summary = [
            'total' => $appointments->count(),
            'scheduled' => $appointments->where('status', Appointment::STATUS_SCHEDULED)->count(),
            'confirmed' => $appointments->where('status', Appointment::STATUS_CONFIRMED)->count(),
            'done' => $appointments->where('status', Appointment::STATUS_DONE)->count(),
            'canceled' => $appointments->where('status', Appointment::STATUS_CANCELED)->count(),
            'outside_hours' => max(0, $appointments->count() - $cards->count()),
            'available' => max(
                0,
                collect($columns)->sum(function (array $column): int {
                    if ($column['closed']) {
                        return 0;
                    }

                    return max(0, intdiv($column['close_minutes'] - $column['open_minutes'], 30));
                })
                    - $cards->where('appointment.status', '!=', Appointment::STATUS_CANCELED)->sum('rowSpan')
            ),
        ];

        $previousDate = ($viewMode === 'day' ? $selectedDate->subDay() : $selectedDate->subWeek())
            ->toDateString();
        $nextDate = ($viewMode === 'day' ? $selectedDate->addDay() : $selectedDate->addWeek())
            ->toDateString();
        $periodLabel = $viewMode === 'day'
            ? $selectedDate->locale('pt_BR')->translatedFormat('l, d \d\e F \d\e Y')
            : $periodStart->locale('pt_BR')->translatedFormat('d M').' - '
                .$periodEnd->locale('pt_BR')->translatedFormat('d M Y');

        return view('agenda.index', [
            'appointments' => $appointments,
            'cards' => $cards,
            'columns' => $columns,
            'date' => $selectedDate->toDateString(),
            'filters' => $validated,
            'nextDate' => $nextDate,
            'periodLabel' => $periodLabel,
            'previousDate' => $previousDate,
            'professionals' => $professionals,
            'selectedProfessional' => $professionals->firstWhere('id', $selectedProfessionalId),
            'services' => $services,
            'slots' => $slots,
            'summary' => $summary,
            'viewMode' => $viewMode,
        ]);
    }

    private function columns(
        string $viewMode,
        CarbonImmutable $periodStart,
        CarbonImmutable $periodEnd,
        $professionals,
        ?int $selectedProfessionalId
    ): array {
        $hours = BarbershopSetting::current()->business_hours
            ?: BarbershopSetting::defaultBusinessHours();

        if ($viewMode === 'day') {
            $dayHours = $hours[strtolower($periodStart->englishDayOfWeek)]
                ?? ['open' => '09:00', 'close' => '18:00', 'closed' => false];

            return $professionals
                ->when($selectedProfessionalId, fn ($items) => $items->where('id', $selectedProfessionalId))
                ->values()
                ->map(fn (Professional $professional) => [
                    'key' => 'professional-'.$professional->id,
                    'professional_id' => $professional->id,
                    'date' => $periodStart->toDateString(),
                    'label' => $professional->name,
                    'subtitle' => $professional->specialty,
                    'today' => $periodStart->isToday(),
                    'closed' => (bool) ($dayHours['closed'] ?? false),
                    'open_minutes' => $this->timeToMinutes($dayHours['open'] ?? '09:00'),
                    'close_minutes' => $this->timeToMinutes($dayHours['close'] ?? '18:00'),
                ])
                ->all();
        }

        $columns = [];
        for ($date = $periodStart; $date->lte($periodEnd); $date = $date->addDay()) {
            $dayHours = $hours[strtolower($date->englishDayOfWeek)]
                ?? ['open' => '09:00', 'close' => '18:00', 'closed' => false];

            if ($dayHours['closed'] ?? false) {
                continue;
            }

            $columns[] = [
                'key' => 'date-'.$date->format('Y-m-d'),
                'professional_id' => $selectedProfessionalId,
                'date' => $date->toDateString(),
                'label' => mb_strtoupper($date->locale('pt_BR')->translatedFormat('D')),
                'subtitle' => $date->format('d/m'),
                'today' => $date->isToday(),
                'closed' => false,
                'open_minutes' => $this->timeToMinutes($dayHours['open'] ?? '09:00'),
                'close_minutes' => $this->timeToMinutes($dayHours['close'] ?? '18:00'),
            ];
        }

        return $columns;
    }

    private function slots(): array
    {
        $hours = BarbershopSetting::current()->business_hours
            ?: BarbershopSetting::defaultBusinessHours();
        $openings = collect($hours)->reject(fn ($day) => $day['closed'] ?? false);
        $opening = $openings->pluck('open')->filter()->min() ?: '09:00';
        $closing = $openings->pluck('close')->filter()->max() ?: '18:00';

        $openingMinutes = $this->timeToMinutes($opening);
        $closingMinutes = max($openingMinutes + 30, $this->timeToMinutes($closing));
        $slots = [];

        for ($minute = $openingMinutes; $minute < $closingMinutes; $minute += 30) {
            $slots[] = sprintf('%02d:%02d', intdiv($minute, 60), $minute % 60);
        }

        return [$slots, $openingMinutes, $closingMinutes];
    }

    private function cards(
        $appointments,
        array $columns,
        string $viewMode,
        int $openingMinutes,
        int $closingMinutes,
        int $slotCount
    ) {
        return $appointments->map(function (Appointment $appointment) use (
            $columns,
            $viewMode,
            $openingMinutes,
            $closingMinutes,
            $slotCount
        ) {
            $columnIndex = collect($columns)->search(function (array $column) use ($appointment, $viewMode) {
                return $viewMode === 'day'
                    ? $column['professional_id'] === $appointment->professional_id
                    : $column['date'] === $appointment->appointment_date->toDateString();
            });

            if ($columnIndex === false) {
                return null;
            }

            $start = $this->timeToMinutes(substr((string) $appointment->start_time, 0, 5));
            $end = $this->timeToMinutes(substr((string) $appointment->end_time, 0, 5));
            $column = $columns[$columnIndex];

            if (
                $column['closed']
                || $start < $openingMinutes
                || $end > $closingMinutes
                || $start < $column['open_minutes']
                || $end > $column['close_minutes']
            ) {
                return null;
            }

            $rowStart = max(0, intdiv(max(0, $start - $openingMinutes), 30));
            $rowSpan = max(1, (int) ceil(max(30, $end - $start) / 30));
            $rowSpan = min($rowSpan, max(1, $slotCount - $rowStart));

            return [
                'appointment' => $appointment,
                'column' => $columnIndex + 2,
                'row' => $rowStart + 2,
                'rowSpan' => $rowSpan,
            ];
        })->filter()->values();
    }

    private function timeToMinutes(string $time): int
    {
        [$hour, $minute] = array_map('intval', explode(':', $time));

        return ($hour * 60) + $minute;
    }
}
