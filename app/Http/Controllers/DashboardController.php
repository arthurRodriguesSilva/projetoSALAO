<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Professional;
use App\Models\Service;
use App\Services\AnalyticsService;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function __construct(private readonly AnalyticsService $analytics)
    {
    }

    public function index(Request $request)
    {
        $validated = $request->validate([
            'period' => ['nullable', Rule::in(['today', 'week', 'month', '30days', 'custom'])],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        [$start, $end, $period] = $this->period($validated);
        abort_if($start->diffInDays($end) > 366, 422, 'O periodo maximo permitido e de 366 dias.');

        $periodAppointments = $this->analytics->loadAppointments($start, $end);
        $todayAppointments = $this->analytics->loadAppointments(
            CarbonImmutable::today(),
            CarbonImmutable::today()
        );
        $weekAppointments = $this->analytics->loadAppointments(
            CarbonImmutable::today()->startOfWeek(CarbonInterface::MONDAY),
            CarbonImmutable::today()->endOfWeek(CarbonInterface::SUNDAY)
        );
        $monthAppointments = $this->analytics->loadAppointments(
            CarbonImmutable::today()->startOfMonth(),
            CarbonImmutable::today()->endOfMonth()
        );

        $metrics = $this->analytics->metrics($periodAppointments);
        $todayMetrics = $this->analytics->metrics($todayAppointments);
        $weekMetrics = $this->analytics->metrics($weekAppointments);
        $monthMetrics = $this->analytics->metrics($monthAppointments);
        $dailySeries = $this->analytics->dailySeries($periodAppointments, $start, $end);
        $statusSeries = $this->analytics->statusSeries($periodAppointments);
        $serviceRanking = $this->analytics->serviceRanking($periodAppointments);
        $professionalRanking = $this->analytics->professionalRanking($periodAppointments);
        $hourRanking = $this->analytics->hourRanking($periodAppointments);
        $bestProfessional = $professionalRanking['labels'][0] ?? 'Sem dados';

        $nextAppointments = Appointment::query()
            ->with(['client', 'professional', 'service'])
            ->whereDate('appointment_date', today()->toDateString())
            ->where('status', '!=', Appointment::STATUS_CANCELED)
            ->orderBy('start_time')
            ->limit(7)
            ->get();

        $newClients = Client::query()
            ->whereBetween('created_at', [$start, $end])
            ->count();
        $recurringClients = $periodAppointments
            ->where('status', '!=', Appointment::STATUS_CANCELED)
            ->countBy('client_id')
            ->filter(fn (int $count) => $count > 1)
            ->count();

        return view('dashboard', [
            'bestProfessional' => $bestProfessional,
            'clients' => Client::count(),
            'dailySeries' => $dailySeries,
            'end' => $end,
            'hourRanking' => $hourRanking,
            'metrics' => $metrics,
            'monthMetrics' => $monthMetrics,
            'newClients' => $newClients,
            'nextAppointments' => $nextAppointments,
            'period' => $period,
            'professionalRanking' => $professionalRanking,
            'professionals' => Professional::count(),
            'recurringClients' => $recurringClients,
            'serviceRanking' => $serviceRanking,
            'services' => Service::count(),
            'start' => $start,
            'statusSeries' => $statusSeries,
            'todayMetrics' => $todayMetrics,
            'weekMetrics' => $weekMetrics,
        ]);
    }

    private function period(array $validated): array
    {
        $period = $validated['period'] ?? 'month';
        $today = CarbonImmutable::today();

        return match ($period) {
            'today' => [$today, $today->endOfDay(), $period],
            'week' => [
                $today->startOfWeek(CarbonInterface::MONDAY),
                $today->endOfWeek(CarbonInterface::SUNDAY),
                $period,
            ],
            '30days' => [$today->subDays(29), $today->endOfDay(), $period],
            'custom' => [
                CarbonImmutable::parse($validated['start_date'] ?? $today->startOfMonth())->startOfDay(),
                CarbonImmutable::parse($validated['end_date'] ?? $today)->endOfDay(),
                $period,
            ],
            default => [$today->startOfMonth(), $today->endOfMonth(), 'month'],
        };
    }
}
