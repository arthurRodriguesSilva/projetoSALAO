<?php

namespace App\Http\Controllers;

use App\Models\Professional;
use App\Services\AnalyticsService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class ProfessionalPerformanceController extends Controller
{
    public function __construct(private readonly AnalyticsService $analytics)
    {
    }

    public function show(Request $request, Professional $professional)
    {
        return $this->performanceView($request, $professional, true);
    }

    public function mine(Request $request)
    {
        $professional = $request->user()->professional
            ?? abort(422, 'Seu usuario ainda nao esta vinculado a um profissional.');

        return $this->performanceView($request, $professional, false);
    }

    private function performanceView(Request $request, Professional $professional, bool $adminView)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $start = CarbonImmutable::parse(
            $validated['start_date'] ?? today()->startOfMonth()->toDateString()
        )->startOfDay();
        $end = CarbonImmutable::parse(
            $validated['end_date'] ?? today()->endOfMonth()->toDateString()
        )->endOfDay();

        abort_if($start->diffInDays($end) > 366, 422, 'O periodo maximo permitido e de 366 dias.');

        $appointments = $this->analytics->loadAppointments($start, $end, $professional->id);
        $metrics = $this->analytics->metrics($appointments);
        $dailySeries = $this->analytics->dailySeries($appointments, $start, $end);
        $statusSeries = $this->analytics->statusSeries($appointments);
        $serviceRanking = $this->analytics->serviceRanking($appointments);
        $hourRanking = $this->analytics->hourRanking($appointments);
        $nextAppointments = $professional->appointments()
            ->with(['client', 'service'])
            ->whereDate('appointment_date', '>=', today()->toDateString())
            ->where('status', '!=', 'canceled')
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->limit(6)
            ->get();

        return view('professionals.performance', compact(
            'adminView',
            'dailySeries',
            'end',
            'hourRanking',
            'metrics',
            'nextAppointments',
            'professional',
            'serviceRanking',
            'start',
            'statusSeries'
        ));
    }
}
