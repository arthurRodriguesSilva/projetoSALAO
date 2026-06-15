<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Professional;
use App\Models\Service;
use App\Services\AnalyticsService;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(private readonly AnalyticsService $analytics)
    {
    }

    public function index(Request $request)
    {
        [$filters, $start, $end] = $this->validatedFilters($request);
        $query = $this->query($filters, $start, $end);
        $allAppointments = (clone $query)->get();
        $appointments = $query->paginate(30)->withQueryString();
        $metrics = $this->analytics->metrics($allAppointments);
        $dailySeries = $this->analytics->dailySeries($allAppointments, $start, $end);
        $statusSeries = $this->analytics->statusSeries($allAppointments);

        return view('reports.index', [
            'appointments' => $appointments,
            'clients' => Client::query()->where('active', true)->orderBy('name')->get(),
            'dailySeries' => $dailySeries,
            'end' => $end,
            'filters' => $filters,
            'metrics' => $metrics,
            'professionals' => Professional::query()->where('active', true)->orderBy('name')->get(),
            'services' => Service::query()->where('active', true)->orderBy('name')->get(),
            'start' => $start,
            'statusSeries' => $statusSeries,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        [$filters, $start, $end] = $this->validatedFilters($request);
        $appointments = $this->query($filters, $start, $end)->get();
        $filename = "relatorio-agendamentos-{$start->format('Ymd')}-{$end->format('Ymd')}.csv";

        return response()->streamDownload(function () use ($appointments): void {
            $handle = fopen('php://output', 'wb');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Data',
                'Horario',
                'Cliente',
                'Profissional',
                'Servico',
                'Status',
                'Valor',
            ], ';');

            foreach ($appointments as $appointment) {
                fputcsv($handle, [
                    $appointment->appointment_date->format('d/m/Y'),
                    substr((string) $appointment->start_time, 0, 5)
                        .' - '.substr((string) $appointment->end_time, 0, 5),
                    $appointment->client?->name,
                    $appointment->professional?->name,
                    $appointment->service?->name,
                    $appointment->statusLabel(),
                    number_format((float) ($appointment->price ?? $appointment->service?->price ?? 0), 2, ',', '.'),
                ], ';');
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validatedFilters(Request $request): array
    {
        $filters = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'professional_id' => ['nullable', 'integer', Rule::exists('professionals', 'id')],
            'service_id' => ['nullable', 'integer', Rule::exists('services', 'id')],
            'client_id' => ['nullable', 'integer', Rule::exists('clients', 'id')],
            'status' => ['nullable', Rule::in([
                Appointment::STATUS_SCHEDULED,
                Appointment::STATUS_CONFIRMED,
                Appointment::STATUS_CANCELED,
                Appointment::STATUS_DONE,
            ])],
        ]);

        $start = CarbonImmutable::parse(
            $filters['start_date'] ?? today()->startOfMonth()->toDateString()
        )->startOfDay();
        $end = CarbonImmutable::parse(
            $filters['end_date'] ?? today()->endOfMonth()->toDateString()
        )->endOfDay();

        abort_if($start->diffInDays($end) > 366, 422, 'O periodo maximo permitido e de 366 dias.');

        return [$filters, $start, $end];
    }

    private function query(array $filters, CarbonImmutable $start, CarbonImmutable $end): Builder
    {
        return Appointment::query()
            ->with(['client', 'professional', 'service'])
            ->whereBetween('appointment_date', [$start->toDateString(), $end->toDateString()])
            ->when($filters['professional_id'] ?? null, fn ($query, $id) => $query
                ->where('professional_id', $id))
            ->when($filters['service_id'] ?? null, fn ($query, $id) => $query
                ->where('service_id', $id))
            ->when($filters['client_id'] ?? null, fn ($query, $id) => $query
                ->where('client_id', $id))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query
                ->where('status', $status))
            ->orderByDesc('appointment_date')
            ->orderByDesc('start_time');
    }
}
