@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Area profissional</span>
        <h1>Ola, {{ $professional->name }}</h1>
        <p>Sua agenda de {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }} e o desempenho deste mes.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('professional.performance') }}" class="btn btn-outline-secondary">Meu desempenho</a>
        <form method="GET" class="d-flex gap-2">
            <input type="date" name="date" class="form-control" value="{{ $date }}" aria-label="Data da agenda">
            <button class="btn btn-primary">Filtrar</button>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="metric-card"><span>Agenda do mes</span><strong>{{ $metrics['total'] }}</strong><small>atendimentos</small></div></div>
    <div class="col-6 col-xl-3"><div class="metric-card"><span>Finalizados</span><strong>{{ $metrics['done'] }}</strong><small>{{ $metrics['attendance_rate'] }}% comparecimento</small></div></div>
    <div class="col-6 col-xl-3"><div class="metric-card"><span>Pendentes</span><strong>{{ $metrics['scheduled'] }}</strong><small>aguardando confirmacao</small></div></div>
    <div class="col-6 col-xl-3"><div class="metric-card metric-card-highlight"><span>Producao do mes</span><strong>R$ {{ number_format($metrics['revenue'], 2, ',', '.') }}</strong><small>{{ $metrics['canceled'] }} cancelamentos</small></div></div>
</div>

@if($nextAppointment)
    <div class="next-appointment-banner mb-4">
        <div>
            <span>Proximo atendimento</span>
            <strong>{{ $nextAppointment->client?->name }}</strong>
            <small>{{ $nextAppointment->service?->name }} · {{ $nextAppointment->appointment_date->format('d/m') }} as {{ substr($nextAppointment->start_time, 0, 5) }}</small>
        </div>
        <span class="status-badge status-{{ $nextAppointment->status }}">{{ $nextAppointment->statusLabel() }}</span>
    </div>
@endif

<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <div class="panel-card h-100">
            <div class="card-section-heading"><div><span class="eyebrow">Agenda</span><h2>Atendimentos do dia</h2></div></div>
            @forelse($appointments as $appointment)
                <div class="appointment-row">
                    <div class="time-pill">{{ substr($appointment->start_time, 0, 5) }}</div>
                    <div class="flex-grow-1">
                        <h3 class="h6 mb-1">{{ $appointment->client?->name }}</h3>
                        <p class="text-muted mb-0">{{ $appointment->service?->name }} · ate {{ substr($appointment->end_time, 0, 5) }}</p>
                    </div>
                    <span class="status-badge status-{{ $appointment->status }}">{{ $appointment->statusLabel() }}</span>
                    <div class="record-actions">
                        @if($appointment->status === 'scheduled')
                            <form action="{{ route('professional.appointments.confirm', $appointment) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-success">Confirmar</button>
                            </form>
                        @elseif($appointment->status === 'confirmed')
                            <form action="{{ route('professional.appointments.done', $appointment) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-primary">Finalizar</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty-state">Nenhum atendimento para esta data.</div>
            @endforelse
        </div>
    </div>
    <div class="col-xl-4">
        <div class="panel-card h-100">
            <div class="card-section-heading"><div><span class="eyebrow">Mes atual</span><h2>Distribuicao por status</h2></div></div>
            <div class="chart-wrap chart-wrap-small"><canvas id="professionalStatusChart"></canvas></div>
        </div>
    </div>
</div>

<div class="panel-card">
    <div class="card-section-heading"><div><span class="eyebrow">Ritmo de trabalho</span><h2>Atendimentos por dia</h2></div></div>
    <div class="chart-wrap"><canvas id="professionalDailyChart"></canvas></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (typeof Chart === 'undefined') return;
    const css = getComputedStyle(document.documentElement);
    Chart.defaults.color = css.getPropertyValue('--color-text-muted').trim();
    Chart.defaults.borderColor = css.getPropertyValue('--color-border').trim();
    Chart.defaults.font.family = 'Inter';

    new Chart(document.getElementById('professionalStatusChart'), {
        type: 'doughnut',
        data: { labels: @json($statusSeries['labels']), datasets: [{ data: @json($statusSeries['values']), backgroundColor: ['#f59e0b', '#0d6efd', '#198754', '#dc3545'], borderWidth: 0, hoverOffset: 7 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '68%' }
    });
    new Chart(document.getElementById('professionalDailyChart'), {
        type: 'line',
        data: { labels: @json($dailySeries['labels']), datasets: [{ label: 'Atendimentos', data: @json($dailySeries['counts']), borderColor: '#0d6efd', backgroundColor: 'rgba(13,110,253,.12)', fill: true, tension: .35 }] },
        options: { responsive: true, maintainAspectRatio: false, interaction: { intersect: false, mode: 'index' } }
    });
});
</script>
@endsection
