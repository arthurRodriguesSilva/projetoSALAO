<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AppointmentScheduler;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AvailableTimeController extends Controller
{
    /**
     * Calcula horários livres sem revelar dados dos clientes ou dos agendamentos.
     */
    public function index(Request $request, AppointmentScheduler $scheduler)
    {
        $data = $request->validate([
            'professional_id' => [
                'required',
                Rule::exists('professionals', 'id')->where('active', true),
            ],
            'service_id' => [
                'required',
                Rule::exists('services', 'id')->where('active', true),
            ],
            'date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        return response()->json([
            'success' => true,
            'data' => $scheduler->availableTimes(
                (int) $data['professional_id'],
                $data['date'],
                (int) $data['service_id']
            ),
        ]);
    }
}
