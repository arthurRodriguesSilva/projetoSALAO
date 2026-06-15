<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Services\AnalyticsService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class ProfessionalAreaController extends Controller
{
    public function __construct(private readonly AnalyticsService $analytics)
    {
    }

    public function dashboard(Request $request)
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date'],
        ]);
        $date = $validated['date'] ?? today()->toDateString();
        $professional = $this->professional();
        $appointments = $professional->appointments()
            ->with(['client', 'service'])
            ->whereDate('appointment_date', $date)
            ->orderBy('start_time')
            ->get();

        $monthStart = CarbonImmutable::parse($date)->startOfMonth();
        $monthEnd = CarbonImmutable::parse($date)->endOfMonth();
        $monthAppointments = $this->analytics->loadAppointments(
            $monthStart,
            $monthEnd,
            $professional->id
        );
        $metrics = $this->analytics->metrics($monthAppointments);
        $dailySeries = $this->analytics->dailySeries($monthAppointments, $monthStart, $monthEnd);
        $statusSeries = $this->analytics->statusSeries($monthAppointments);
        $nextAppointment = $professional->appointments()
            ->with(['client', 'service'])
            ->whereDate('appointment_date', '>=', today()->toDateString())
            ->whereIn('status', [Appointment::STATUS_SCHEDULED, Appointment::STATUS_CONFIRMED])
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->first();

        return view('professional.dashboard', compact(
            'appointments',
            'dailySeries',
            'date',
            'metrics',
            'nextAppointment',
            'professional',
            'statusSeries'
        ));
    }

    public function confirm(Appointment $appointment)
    {
        $this->authorizeAppointment($appointment);

        if ($appointment->status !== Appointment::STATUS_SCHEDULED) {
            return back()->with('error', 'Apenas agendamentos pendentes podem ser confirmados.');
        }

        $appointment->update(['status' => Appointment::STATUS_CONFIRMED]);

        return back()->with('success', 'Agendamento confirmado.');
    }

    public function done(Appointment $appointment)
    {
        $this->authorizeAppointment($appointment);

        if ($appointment->status !== Appointment::STATUS_CONFIRMED) {
            return back()->with('error', 'Apenas agendamentos confirmados podem ser finalizados.');
        }

        $appointment->update(['status' => Appointment::STATUS_DONE]);

        return back()->with('success', 'Atendimento finalizado.');
    }

    private function authorizeAppointment(Appointment $appointment): void
    {
        abort_unless($appointment->professional_id === $this->professional()->id, 403);
    }

    private function professional()
    {
        return request()->user()->professional
            ?? abort(422, 'Seu usuário ainda não está vinculado a um profissional.');
    }
}
