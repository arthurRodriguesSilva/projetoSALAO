@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Inteligencia operacional</span>
        <h1>Relatorios</h1>
        <p>Filtre agendamentos, acompanhe resultados e exporte os dados em CSV.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Imprimir</button>
        <a href="{{ route('reports.csv', request()->query()) }}" class="btn btn-primary">Exportar CSV</a>
    </div>
</div>

<div class="panel-card report-filter-card mb-4">
    <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end" data-loading-form>
        <div class="col-sm-6 col-lg-2">
            <label for="start_date" class="form-label">Data inicial</label>
            <input id="start_date" type="date" name="start_date" value="{{ $start->toDateString() }}" class="form-control">
        </div>
        <div class="col-sm-6 col-lg-2">
            <label for="end_date" class="form-label">Data final</label>
            <input id="end_date" type="date" name="end_date" value="{{ $end->toDateString() }}" class="form-control">
        </div>
        <div class="col-md-4 col-lg-2">
            <label for="professional_id" class="form-label">Profissional</label>
            <select id="professional_id" name="professional_id" class="form-select">
                <option value="">Todos</option>
                @foreach($professionals as $professional)
                    <option value="{{ $professional->id }}" @selected(($filters['professional_id'] ?? null) == $professional->id)>{{ $professional->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 col-lg-2">
            <label for="service_id" class="form-label">Servico</label>
            <select id="service_id" name="service_id" class="form-select">
                <option value="">Todos</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}" @selected(($filters['service_id'] ?? null) == $service->id)>{{ $service->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 col-lg-2">
            <label for="client_id" class="form-label">Cliente</label>
            <select id="client_id" name="client_id" class="form-select">
                <option value="">Todos</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" @selected(($filters['client_id'] ?? null) == $client->id)>{{ $client->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 col-lg-2">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Todos</option>
                <option value="scheduled" @selected(($filters['status'] ?? null) === 'scheduled')>Pendente</option>
                <option value="confirmed" @selected(($filters['status'] ?? null) === 'confirmed')>Confirmado</option>
                <option value="done" @selected(($filters['status'] ?? null) === 'done')>Finalizado</option>
                <option value="canceled" @selected(($filters['status'] ?? null) === 'canceled')>Cancelado</option>
            </select>
        </div>
        <div class="col-12 d-flex flex-wrap gap-2">
            <button class="btn btn-primary" type="submit" data-loading-button>Gerar relatorio</button>
            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Limpar filtros</a>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="metric-card"><span>Registros</span><strong>{{ $metrics['total'] }}</strong><small>no periodo</small></div></div>
    <div class="col-6 col-xl-3"><div class="metric-card"><span>Finalizados</span><strong>{{ $metrics['done'] }}</strong><small>{{ $metrics['attendance_rate'] }}% comparecimento</small></div></div>
    <div class="col-6 col-xl-3"><div class="metric-card"><span>Cancelados</span><strong>{{ $metrics['canceled'] }}</strong><small>{{ $metrics['cancellation_rate'] }}% do total</small></div></div>
    <div class="col-6 col-xl-3"><div class="metric-card metric-card-highlight"><span>Faturamento</span><strong>R$ {{ number_format($metrics['revenue'], 2, ',', '.') }}</strong><small>ticket medio R$ {{ number_format($metrics['average_ticket'], 2, ',', '.') }}</small></div></div>
</div>

<div class="row g-4 mb-4 report-charts">
    <div class="col-xl-8">
        <div class="panel-card h-100">
            <div class="card-section-heading"><div><span class="eyebrow">Evolucao</span><h2>Agendamentos por dia</h2></div></div>
            <div class="chart-wrap"><canvas id="reportDailyChart"></canvas></div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="panel-card h-100">
            <div class="card-section-heading"><div><span class="eyebrow">Status</span><h2>Distribuicao</h2></div></div>
            <div class="chart-wrap"><canvas id="reportStatusChart"></canvas></div>
        </div>
    </div>
</div>

<div class="panel-card report-table-card">
    <div class="card-section-heading">
        <div><span class="eyebrow">Detalhamento</span><h2>Agendamentos encontrados</h2></div>
        <small class="text-muted">{{ $appointments->total() }} registros</small>
    </div>
    <div class="table-responsive">
        <table class="table align-middle report-table">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Cliente</th>
                    <th>Profissional</th>
                    <th>Servico</th>
                    <th>Status</th>
                    <th class="text-end">Valor</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $appointment)
                    <tr>
                        <td>
                            <strong>{{ $appointment->appointment_date->format('d/m/Y') }}</strong>
                            <small class="d-block text-muted">{{ substr($appointment->start_time, 0, 5) }} - {{ substr($appointment->end_time, 0, 5) }}</small>
                        </td>
                        <td>{{ $appointment->client?->name }}</td>
                        <td>{{ $appointment->professional?->name }}</td>
                        <td>{{ $appointment->service?->name }}</td>
                        <td><span class="status-badge status-{{ $appointment->status }}">{{ $appointment->statusLabel() }}</span></td>
                        <td class="text-end">R$ {{ number_format((float) ($appointment->price ?? $appointment->service?->price ?? 0), 2, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty-state">Nenhum agendamento encontrado com estes filtros.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $appointments->links() }}</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-loading-form]').forEach(form => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('[data-loading-button]');
            if (button) {
                button.disabled = true;
                button.textContent = 'Gerando...';
            }
        });
    });

    if (typeof Chart === 'undefined') return;
    const css = getComputedStyle(document.documentElement);
    Chart.defaults.color = css.getPropertyValue('--color-text-muted').trim();
    Chart.defaults.borderColor = css.getPropertyValue('--color-border').trim();
    Chart.defaults.font.family = 'Inter';

    new Chart(document.getElementById('reportDailyChart'), {
        type: 'line',
        data: {
            labels: @json($dailySeries['labels']),
            datasets: [
                { label: 'Agendamentos', data: @json($dailySeries['counts']), borderColor: '#0d6efd', backgroundColor: 'rgba(13, 110, 253, .12)', fill: true, tension: .35 },
                { label: 'Faturamento (R$)', data: @json($dailySeries['revenue']), borderColor: '#198754', tension: .35, yAxisID: 'revenue' }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            scales: { revenue: { position: 'right', grid: { display: false }, beginAtZero: true } }
        }
    });

    new Chart(document.getElementById('reportStatusChart'), {
        type: 'doughnut',
        data: {
            labels: @json($statusSeries['labels']),
            datasets: [{ data: @json($statusSeries['values']), backgroundColor: ['#f59e0b', '#0d6efd', '#198754', '#dc3545'], borderWidth: 0, hoverOffset: 7 }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '68%' }
    });
});
</script>
@endsection
