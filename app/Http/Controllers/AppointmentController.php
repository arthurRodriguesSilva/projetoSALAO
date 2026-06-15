<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Professional;
use App\Models\Service;
use App\Services\AppointmentScheduler;
use RuntimeException;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['client', 'professional', 'service'])
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->get();

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->orderBy('name')->get();
        $professionals = Professional::where('active', true)->orderBy('name')->get();
        $services = Service::where('active', true)->orderBy('name')->get();

        return view('appointments.create', compact('clients', 'professionals', 'services'));
    }

    public function store(
        StoreAppointmentRequest $request,
        AppointmentScheduler $scheduler
    ) {
        try {
            $scheduler->create($request->validated() + [
                'status' => Appointment::STATUS_SCHEDULED,
            ]);
        } catch (RuntimeException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }

        return redirect()->route('appointments.index')
            ->with('success', 'Agendamento criado com sucesso.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'Agendamento removido.');
    }

    public function confirm(Appointment $appointment)
    {
        if ($appointment->status !== Appointment::STATUS_SCHEDULED) {
            return back()->with('error', 'Só agendamentos pendentes podem ser confirmados.');
        }

        $appointment->update(['status' => Appointment::STATUS_CONFIRMED]);

        return back()->with('success', 'Agendamento confirmado.');
    }

    public function cancel(Appointment $appointment)
    {
        if ($appointment->status === Appointment::STATUS_DONE) {
            return back()->with('error', 'Um atendimento finalizado não pode ser cancelado.');
        }

        if ($appointment->status === Appointment::STATUS_CANCELED) {
            return back()->with('error', 'Esse agendamento já está cancelado.');
        }

        $appointment->update(['status' => Appointment::STATUS_CANCELED]);

        return back()->with('success', 'Agendamento cancelado.');
    }

    public function done(Appointment $appointment)
    {
        if ($appointment->status !== Appointment::STATUS_CONFIRMED) {
            return back()->with('error', 'Só agendamentos confirmados podem ser finalizados.');
        }

        $appointment->update(['status' => Appointment::STATUS_DONE]);

        return back()->with('success', 'Atendimento finalizado.');
    }
}
