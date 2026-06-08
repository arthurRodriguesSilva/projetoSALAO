@extends('layouts.app')

@section('content')

<h1 class="mb-4">
    Dashboard
</h1>

{{-- AGENDA DE HOJE --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        Agenda de Hoje ({{ $appointmentsToday }})
    </div>

    <div class="card-body">

        @forelse($nextAppointments as $appointment)

            <div class="border-bottom py-2">

                <strong>
                    {{ $appointment->start_time }}
                </strong>

                -

                {{ $appointment->client->name ?? 'Sem cliente' }}

                <span class="text-muted">
                    | {{ $appointment->professional->name ?? '' }}
                    | {{ $appointment->service->name ?? '' }}
                </span>

                <span class="float-end badge
                    @if($appointment->status == 'confirmed') bg-success
                    @elseif($appointment->status == 'canceled') bg-danger
                    @elseif($appointment->status == 'done') bg-dark
                    @else bg-warning text-dark
                    @endif
                ">
                    {{ strtoupper($appointment->status) }}
                </span>

            </div>

        @empty

            <p class="mb-0">
                Nenhum agendamento para hoje.
            </p>

        @endforelse

    </div>

</div>

{{-- INDICADORES --}}
<div class="row mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>Clientes</h6>
                <h2>{{ $clients }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>Profissionais</h6>
                <h2>{{ $professionals }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>Serviços</h6>
                <h2>{{ $services }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>Agendamentos</h6>
                <h2>{{ $appointments }}</h2>
            </div>
        </div>
    </div>

</div>

{{-- STATUS --}}
<div class="row mb-5">

    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h6>Hoje</h6>
                <h2>{{ $appointmentsToday }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h6>Confirmados</h6>
                <h2>{{ $confirmed }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <h6>Cancelados</h6>
                <h2>{{ $canceled }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-dark text-white">
            <div class="card-body text-center">
                <h6>Finalizados</h6>
                <h2>{{ $done }}</h2>
            </div>
        </div>
    </div>

</div>

{{-- RECEITA + GRÁFICOS --}}
<div class="row">

    <div class="col-md-4">

        <div class="card shadow-sm mb-4">
            <div class="card-body text-center">

                <h5>
                    Receita Estimada
                </h5>

                <h2 class="text-success">
                    R$ {{ number_format($revenue, 2, ',', '.') }}
                </h2>

            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <h6 class="mb-3">
                    Status dos Agendamentos
                </h6>

                <div style="height:250px;">
                    <canvas id="statusChart"></canvas>
                </div>

            </div>
        </div>

    </div>

    <div class="col-md-8">

        <div class="card shadow-sm">
            <div class="card-body">

                <h6 class="mb-3">
                    Agendamentos por Mês
                </h6>

                <div style="height:250px;">
                    <canvas id="monthChart"></canvas>
                </div>

            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

new Chart(
    document.getElementById('statusChart'),
    {
        type: 'doughnut',
        data: {
            labels: [
                'Confirmados',
                'Cancelados',
                'Finalizados'
            ],
            datasets: [{
                data: [
                    {{ $confirmed }},
                    {{ $canceled }},
                    {{ $done }}
                ],
                backgroundColor: [
                    '#198754',
                    '#dc3545',
                    '#212529'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    }
);

new Chart(
    document.getElementById('monthChart'),
    {
        type: 'bar',
        data: {
            labels: [
                'M1',
                'M2',
                'M3',
                'M4',
                'M5',
                'M6'
            ],
            datasets: [{
                label: 'Agendamentos',
                data: @json($monthlyAppointments)
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    }
);

</script>

@endsection