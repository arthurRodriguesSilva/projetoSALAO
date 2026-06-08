<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        // data do filtro ou hoje
        $date = $request->date ?? date('Y-m-d');

        $appointments = Appointment::with([
            'client',
            'professional',
            'service'
        ])
        ->whereDate('appointment_date', $date)
        ->orderBy('start_time')
        ->get();

        return view('agenda.index', compact('appointments', 'date'));
    }
}