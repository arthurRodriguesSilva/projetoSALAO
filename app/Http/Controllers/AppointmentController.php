<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Professional;
use App\Models\Service;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with([
            'client',
            'professional',
            'service'
        ])
        ->orderBy('appointment_date')
        ->orderBy('start_time')
        ->get();

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $clients = Client::orderBy('name')->get();
        $professionals = Professional::orderBy('name')->get();
        $services = Service::orderBy('name')->get();

        return view('appointments.create', compact(
            'clients',
            'professionals',
            'services'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'professional_id' => 'required|exists:professionals,id',
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        $exists = Appointment::where('professional_id', $request->professional_id)
            ->where('appointment_date', $request->appointment_date)
            ->where(function ($q) use ($request) {
                $q->where('start_time', '<', $request->end_time)
                  ->where('end_time', '>', $request->start_time);
            })
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->with('error', 'Esse horário já está ocupado!');
        }

        Appointment::create([
            'client_id' => $request->client_id,
            'professional_id' => $request->professional_id,
            'service_id' => $request->service_id,
            'appointment_date' => $request->appointment_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => 'scheduled',
            'notes' => $request->notes ?? null,
        ]);

        return redirect('/appointments')
            ->with('success', 'Agendamento criado com sucesso!');
    }

    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return redirect('/appointments')
            ->with('success', 'Agendamento removido!');
    }

    public function confirm($id)
    {
        $appointment = Appointment::findOrFail($id);

        if ($appointment->status !== 'scheduled') {
            return back()->with('error', 'Só pendentes podem ser confirmados.');
        }

        $appointment->update(['status' => 'confirmed']);

        return back()->with('success', 'Agendamento confirmado!');
    }

    public function cancel($id)
    {
        $appointment = Appointment::findOrFail($id);

        if ($appointment->status === 'done') {
            return back()->with('error', 'Já finalizado não pode ser cancelado.');
        }

        $appointment->update(['status' => 'canceled']);

        return back()->with('success', 'Agendamento cancelado!');
    }

    public function done($id)
    {
        $appointment = Appointment::findOrFail($id);

        if ($appointment->status !== 'confirmed') {
            return back()->with('error', 'Só confirmados podem ser finalizados.');
        }

        $appointment->update(['status' => 'done']);

        return back()->with('success', 'Atendimento finalizado!');
    }
}