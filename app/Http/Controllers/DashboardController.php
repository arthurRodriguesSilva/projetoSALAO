<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Professional;
use App\Models\Service;
use App\Models\Appointment;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = date('Y-m-d');

        $clients = Client::count();
        $professionals = Professional::count();
        $services = Service::count();
        $appointments = Appointment::count();

        $appointmentsToday = Appointment::whereDate('appointment_date', $today)->count();

        $confirmed = Appointment::where('status', 'confirmed')->count();
        $canceled = Appointment::where('status', 'canceled')->count();
        $done = Appointment::where('status', 'done')->count();

        $nextAppointments = Appointment::with([
            'client',
            'professional',
            'service'
        ])
        ->whereDate('appointment_date', $today)
        ->orderBy('start_time')
        ->limit(7)
        ->get();

        $monthlyAppointments = Appointment::select(
                DB::raw('COUNT(*) as total'),
                DB::raw('MONTH(appointment_date) as month')
            )
            ->whereRaw('appointment_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total');

        $revenue = Appointment::where('status', 'done')
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->sum('services.price');

        return view('dashboard', compact(
            'clients',
            'professionals',
            'services',
            'appointments',
            'appointmentsToday',
            'confirmed',
            'canceled',
            'done',
            'nextAppointments',
            'monthlyAppointments',
            'revenue'
        ));
    }
}
