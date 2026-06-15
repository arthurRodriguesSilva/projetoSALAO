<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientAppointmentRequest;
use App\Jobs\SendAppointmentConfirmationEmail;
use App\Jobs\SendAppointmentConfirmationWhatsApp;
use App\Models\Appointment;
use App\Models\BarbershopSetting;
use App\Models\Client;
use App\Models\Professional;
use App\Models\Service;
use App\Services\AppointmentScheduler;
use RuntimeException;
use Throwable;

class ClientAreaController extends Controller
{
    public function dashboard()
    {
        $client = $this->client();
        $settings = BarbershopSetting::current();
        $services = Service::where('active', true)->orderBy('name')->get();
        $appointments = $client->appointments()
            ->with(['professional', 'service'])
            ->orderByDesc('appointment_date')
            ->orderByDesc('start_time')
            ->get();

        return view('client.dashboard', compact('client', 'settings', 'services', 'appointments'));
    }

    public function index()
    {
        $appointments = $this->client()->appointments()
            ->with(['professional', 'service'])
            ->orderByDesc('appointment_date')
            ->orderByDesc('start_time')
            ->get();

        return view('client.appointments.index', compact('appointments'));
    }

    public function create()
    {
        $client = $this->client();
        $services = Service::where('active', true)->orderBy('name')->get();
        $professionals = Professional::where('active', true)->orderBy('name')->get();

        return view('client.appointments.create', compact('client', 'services', 'professionals'));
    }

    public function store(
        StoreClientAppointmentRequest $request,
        AppointmentScheduler $scheduler
    ) {
        $data = $request->validated();
        $available = collect($scheduler->availableTimes(
            (int) $data['professional_id'],
            $data['appointment_date'],
            (int) $data['service_id']
        ));
        $slot = $available->firstWhere('start', $data['start_time']);

        if (! $slot) {
            return back()->withInput()->with('error', 'Selecione um horário disponível.');
        }

        try {
            $client = $this->client();
            $client->update(['phone' => $data['phone']]);

            $appointment = $scheduler->create([
                'client_id' => $client->id,
                'professional_id' => $data['professional_id'],
                'service_id' => $data['service_id'],
                'appointment_date' => $data['appointment_date'],
                'start_time' => $slot['start'],
                'end_time' => $slot['end'],
                'status' => Appointment::STATUS_SCHEDULED,
                'notes' => $data['notes'] ?? null,
            ]);
        } catch (RuntimeException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }

        // Cada canal possui um job independente: uma falha não cancela o agendamento.
        foreach ([
            SendAppointmentConfirmationEmail::class,
            SendAppointmentConfirmationWhatsApp::class,
        ] as $job) {
            try {
                $job::dispatch($appointment->id)->afterCommit();
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return redirect()->route('client.appointments.show', $appointment)
            ->with('success', 'Seu agendamento foi criado.');
    }

    public function show(Appointment $appointment)
    {
        $this->authorizeOwnership($appointment);
        $appointment->load(['professional', 'service']);
        $settings = BarbershopSetting::current();

        return view('client.appointments.show', compact('appointment', 'settings'));
    }

    public function cancel(Appointment $appointment)
    {
        $this->authorizeOwnership($appointment);

        if (! in_array($appointment->status, [
            Appointment::STATUS_SCHEDULED,
            Appointment::STATUS_CONFIRMED,
        ], true)) {
            return back()->with('error', 'Este agendamento não pode mais ser cancelado.');
        }

        $appointment->update(['status' => Appointment::STATUS_CANCELED]);

        return back()->with('success', 'Agendamento cancelado.');
    }

    private function authorizeOwnership(Appointment $appointment): void
    {
        abort_unless($appointment->client_id === $this->client()->id, 403);
    }

    private function client(): Client
    {
        return request()->user()->client
            ?? abort(422, 'Seu usuário ainda não possui um perfil de cliente.');
    }
}
