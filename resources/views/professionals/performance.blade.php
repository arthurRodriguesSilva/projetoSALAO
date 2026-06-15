@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">{{ $adminView ? 'Desempenho da equipe' : 'Meu desempenho' }}</span>
        <h1>{{ $professional->name }}</h1>
        <p>{{ $professional->specialty }} · indicadores entre {{ $start->format('d/m/Y') }} e {{ $end->format('d/m/Y') }}.</p>
    </div>
    @if($adminView)
        <a href="{{ route('professionals.index') }}" class="btn btn-outline-secondary">Voltar para equipe</a>
    @else
        <a href="{{ route('professional.dashboard') }}" class="btn btn-outline-secondary">Voltar para agenda</a>
    @endif
</div>

<div class="panel-card report-filter-card mb-4">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-sm-6 col-lg-3">
            <label for="start_date" class="form-label">Data inicial</label>
            <input id="start_date" type="date" name="start_date" value="{{ $start->toDateString() }}" class="form-control">
        </div>
        <div class="col-sm-6 col-lg-3">
            <label for="end_date" class="form-label">Data final</label>
            <input id="end_date" type="date" name="end_date" value="{{ $end->toDateString() }}" class="form-control">
        </div>
        <div class="col-lg-auto">
            <button class="btn btn-primary" type="submit">Atualizar periodo</button>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="metric-card"><span>Atendimentos</span><strong>{{ $metrics['total'] }}</strong><small>no periodo</small></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="metric-card"><span>Finalizados</span><strong>{{ $metrics['done'] }}</strong><small>{{ $metrics['attendance_rate'] }}% de comparecimento</small></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="metric-card"><span>Cancelamentos</span><strong>{{ $metrics['canceled'] }}</strong><small>{{ $metrics['cancellation_rate'] }}% da agenda</small></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="metric-card metric-card-highlight"><span>Producao gerada</span><strong>R$ {{ number_format($metrics['revenue'], 2, ',', '.') }}</strong><small>ticket medio R$ {{ number_format($metrics['average_ticket'], 2, ',', '.') }}</small></div>
    </div>
</div>

<div class="analytics-grid mb-4">
    <section class="panel-card analytics-card analytics-card-wide">
        <div class="card-section-heading">
            <div><span class="eyebrow">Evolucao</span><h2>Atendimentos por dia</h2></div>
        </div>
        <div class="chart-wrap"><canvas id="performanceDailyChart"></canvas></div>
    </section>
    <section class="panel-card analytics-card">
        <div class="card-section-heading">
            <div><span class="eyebrow">Distribuicao</span><h2>Status da agenda</h2></div>
        </div>
        <div class="chart-wrap chart-wrap-small"><canvas id="performanceStatusChart"></canvas></div>
    </section>
    <section class="panel-card analytics-card">
        <div class="card-section-heading">
            <div><span class="eyebrow">Preferencias</span><h2>Servicos mais realizados</h2></div>
        </div>
        <div class="chart-wrap chart-wrap-small"><canvas id="performanceServicesChart"></canvas></div>
    </section>
    <section class="panel-card analytics-card analytics-card-wide">
        <div class="card-section-heading">
            <div><span class="eyebrow">Demanda</span><h2>Horarios mais movimentados</h2></div>
        </div>
        <div class="chart-wrap chart-wrap-small"><canvas id="performanceHoursChart"></canvas></div>
    </section>
</div>

<div class="panel-card">
    <div class="card-section-heading">
        <div><span class="eyebrow">Proximos horarios</span><h2>Agenda futura</h2></div>
    </div>
    @forelse($nextAppointments as $appointment)
        <div class="appointment-row">
            <div class="appointment-date">
                <strong>{{ $appointment->appointment_date->format('d') }}</strong>
                <span>{{ $appointment->appointment_date->locale('pt_BR')->translatedFormat('M') }}</span>
            </div>
            <div class="flex-grow-1">
                <h3 class="h6 mb-1">{{ $appointment->client?->name }}</h3>
                <p class="mb-0 text-muted">{{ $appointment->service?->name }} · {{ substr($appointment->start_time, 0, 5) }}</p>
            </div>
            <span class="status-badge status-{{ $appointment->status }}">{{ $appointment->statusLabel() }}</span>
        </div>
    @empty
        <div class="empty-state">Nenhum atendimento futuro encontrado.</div>
    @endforelse
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (typeof Chart === 'undefined') return;

    const css = getComputedStyle(document.documentElement);
    const textColor = css.getPropertyValue('--color-text-muted').trim();
    const gridColor = css.getPropertyValue('--color-border').trim();
    const primary = css.getPropertyValue('--color-primary').trim();
    Chart.defaults.color = textColor;
    Chart.defaults.borderColor = gridColor;
    Chart.defaults.font.family = 'Inter';

    new Chart(document.getElementById('performanceDailyChart'), {
        type: 'line',
        data: {
            labels: @json($dailySeries['labels']),
            datasets: [{
                label: 'Atendimentos',
                data: @json($dailySeries['counts']),
                borderColor: primary,
                backgroundColor: 'rgba(13, 110, 253, .13)',
                fill: true,
                tension: .35,
                pointRadius: 3,
                pointHoverRadius: 6
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, interaction: { intersect: false, mode: 'index' } }
    });

    new Chart(document.getElementById('performanceStatusChart'), {
        type: 'doughnut',
        data: {
            labels: @json($statusSeries['labels']),
            datasets: [{
                data: @json($statusSeries['values']),
                backgroundColor: ['#f59e0b', '#0d6efd', '#198754', '#dc3545'],
                borderWidth: 0,
                hoverOffset: 7
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '68%' }
    });

    new Chart(document.getElementById('performanceServicesChart'), {
        type: 'bar',
        data: {
            labels: @json($serviceRanking['labels']),
            datasets: [{ label: 'Servicos', data: @json($serviceRanking['values']), backgroundColor: primary, borderRadius: 7 }]
        },
        options: { responsive: true, maintainAspectRatio: false, indexAxis: 'y', plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('performanceHoursChart'), {
        type: 'bar',
        data: {
            labels: @json($hourRanking['labels']),
            datasets: [{ label: 'Agendamentos', data: @json($hourRanking['values']), backgroundColor: '#6f42c1', borderRadius: 7 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });
});
</script>
@endsection
