@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Visao executiva</span>
        <h1>Dashboard administrativo</h1>
        <p>Indicadores financeiros, operacionais e de desempenho da equipe.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Abrir relatorios</a>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary">+ Novo agendamento</a>
    </div>
</div>

<div class="dashboard-period-bar panel-card mb-4">
    <div class="d-flex flex-wrap align-items-end gap-2">
        @foreach(['today' => 'Hoje', 'week' => 'Semana', 'month' => 'Mes', '30days' => '30 dias'] as $value => $label)
            <a href="{{ route('dashboard', ['period' => $value]) }}"
               class="btn btn-sm {{ $period === $value ? 'btn-primary' : 'btn-outline-secondary' }}">
                {{ $label }}
            </a>
        @endforeach
        <form method="GET" class="d-flex flex-wrap align-items-end gap-2 ms-lg-auto">
            <input type="hidden" name="period" value="custom">
            <div>
                <label for="start_date" class="form-label">De</label>
                <input id="start_date" type="date" name="start_date" value="{{ $start->toDateString() }}" class="form-control form-control-sm">
            </div>
            <div>
                <label for="end_date" class="form-label">Ate</label>
                <input id="end_date" type="date" name="end_date" value="{{ $end->toDateString() }}" class="form-control form-control-sm">
            </div>
            <button class="btn btn-sm btn-outline-primary" type="submit">Aplicar periodo</button>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xxl-3">
        <div class="metric-card">
            <span>Agendamentos hoje</span>
            <strong>{{ $todayMetrics['total'] }}</strong>
            <small>{{ $todayMetrics['confirmed'] }} confirmados</small>
        </div>
    </div>
    <div class="col-sm-6 col-xxl-3">
        <div class="metric-card">
            <span>Agenda da semana</span>
            <strong>{{ $weekMetrics['total'] }}</strong>
            <small>{{ $weekMetrics['done'] }} finalizados</small>
        </div>
    </div>
    <div class="col-sm-6 col-xxl-3">
        <div class="metric-card">
            <span>Agenda do mes</span>
            <strong>{{ $monthMetrics['total'] }}</strong>
            <small>{{ $monthMetrics['cancellation_rate'] }}% cancelamentos</small>
        </div>
    </div>
    <div class="col-sm-6 col-xxl-3">
        <div class="metric-card metric-card-highlight">
            <span>Faturamento do mes</span>
            <strong>R$ {{ number_format($monthMetrics['revenue'], 2, ',', '.') }}</strong>
            <small>ticket medio R$ {{ number_format($monthMetrics['average_ticket'], 2, ',', '.') }}</small>
        </div>
    </div>
</div>

<div class="dashboard-insight-strip mb-4">
    <div><span>Profissional destaque</span><strong>{{ $bestProfessional }}</strong></div>
    <div><span>Novos clientes</span><strong>{{ $newClients }}</strong></div>
    <div><span>Clientes recorrentes</span><strong>{{ $recurringClients }}</strong></div>
    <div><span>Taxa de comparecimento</span><strong>{{ $metrics['attendance_rate'] }}%</strong></div>
</div>

<div class="analytics-grid mb-4">
    <section class="panel-card analytics-card analytics-card-wide">
        <div class="card-section-heading">
            <div><span class="eyebrow">Tendencia</span><h2>Agendamentos e faturamento</h2></div>
        </div>
        <div class="chart-wrap"><canvas id="dashboardDailyChart"></canvas></div>
    </section>
    <section class="panel-card analytics-card">
        <div class="card-section-heading">
            <div><span class="eyebrow">Operacao</span><h2>Status da agenda</h2></div>
        </div>
        <div class="chart-wrap chart-wrap-small"><canvas id="dashboardStatusChart"></canvas></div>
    </section>
    <section class="panel-card analytics-card">
        <div class="card-section-heading">
            <div><span class="eyebrow">Mix de servicos</span><h2>Mais realizados</h2></div>
        </div>
        <div class="chart-wrap chart-wrap-small"><canvas id="dashboardServicesChart"></canvas></div>
    </section>
    <section class="panel-card analytics-card analytics-card-wide">
        <div class="card-section-heading">
            <div><span class="eyebrow">Equipe</span><h2>Desempenho por profissional</h2></div>
        </div>
        <div class="chart-wrap chart-wrap-small"><canvas id="dashboardProfessionalsChart"></canvas></div>
    </section>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="panel-card h-100">
            <div class="card-section-heading">
                <div><span class="eyebrow">Hoje</span><h2>Proximos atendimentos</h2></div>
                <a href="{{ route('agenda', ['view' => 'day']) }}">Abrir agenda</a>
            </div>
            @forelse($nextAppointments as $appointment)
                <div class="appointment-row">
                    <div class="time-pill">{{ substr($appointment->start_time, 0, 5) }}</div>
                    <div class="flex-grow-1">
                        <h3 class="h6 mb-1">{{ $appointment->client?->name }}</h3>
                        <p class="mb-0 text-muted">{{ $appointment->service?->name }} com {{ $appointment->professional?->name }}</p>
                    </div>
                    <span class="status-badge status-{{ $appointment->status }}">{{ $appointment->statusLabel() }}</span>
                </div>
            @empty
                <div class="empty-state">Nenhum atendimento marcado para hoje.</div>
            @endforelse
        </div>
    </div>
    <div class="col-xl-4">
        <div class="panel-card h-100">
            <div class="card-section-heading">
                <div><span class="eyebrow">Estrutura</span><h2>Base cadastrada</h2></div>
            </div>
            <div class="status-summary">
                <div><span>Clientes</span><strong>{{ $clients }}</strong></div>
                <div><span>Profissionais</span><strong>{{ $professionals }}</strong></div>
                <div><span>Servicos</span><strong>{{ $services }}</strong></div>
                <div><span>Horarios de pico</span><strong>{{ $hourRanking['labels'][0] ?? '-' }}</strong></div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (typeof Chart === 'undefined') return;
    const css = getComputedStyle(document.documentElement);
    Chart.defaults.color = css.getPropertyValue('--color-text-muted').trim();
    Chart.defaults.borderColor = css.getPropertyValue('--color-border').trim();
    Chart.defaults.font.family = 'Inter';

    new Chart(document.getElementById('dashboardDailyChart'), {
        type: 'line',
        data: {
            labels: @json($dailySeries['labels']),
            datasets: [
                { label: 'Agendamentos', data: @json($dailySeries['counts']), borderColor: '#0d6efd', backgroundColor: 'rgba(13,110,253,.12)', fill: true, tension: .35 },
                { label: 'Faturamento (R$)', data: @json($dailySeries['revenue']), borderColor: '#198754', tension: .35, yAxisID: 'revenue' }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false, interaction: { intersect: false, mode: 'index' }, scales: { revenue: { position: 'right', grid: { display: false }, beginAtZero: true } } }
    });

    new Chart(document.getElementById('dashboardStatusChart'), {
        type: 'doughnut',
        data: { labels: @json($statusSeries['labels']), datasets: [{ data: @json($statusSeries['values']), backgroundColor: ['#f59e0b', '#0d6efd', '#198754', '#dc3545'], borderWidth: 0, hoverOffset: 7 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '68%' }
    });

    new Chart(document.getElementById('dashboardServicesChart'), {
        type: 'bar',
        data: { labels: @json($serviceRanking['labels']), datasets: [{ data: @json($serviceRanking['values']), backgroundColor: '#0d6efd', borderRadius: 7 }] },
        options: { responsive: true, maintainAspectRatio: false, indexAxis: 'y', plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('dashboardProfessionalsChart'), {
        type: 'bar',
        data: { labels: @json($professionalRanking['labels']), datasets: [{ label: 'Faturamento (R$)', data: @json($professionalRanking['revenue']), backgroundColor: '#6f42c1', borderRadius: 7 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });
});
</script>
@endsection
