@extends('layouts.app')

@section('content')

<h1 class="mb-4">Agendamentos</h1>

<a href="/appointments/create" class="btn btn-primary mb-3">
    Novo Agendamento
</a>

@foreach($appointments as $appointment)

<div class="card mb-3 shadow-sm border-0">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center">

            {{-- CLIENTE + INFO --}}
            <div>

                <h5 class="mb-1">
                    {{ $appointment->client->name ?? 'Sem cliente' }}
                </h5>

                <small class="text-muted">
                    {{ $appointment->professional->name ?? 'Sem profissional' }} |
                    {{ $appointment->service->name ?? 'Sem serviço' }}
                </small>

                <div class="mt-1">
                    <small>
                        {{ $appointment->appointment_date }} às {{ $appointment->start_time }}
                    </small>
                </div>

            </div>

            {{-- STATUS --}}
            <span class="badge
                @if($appointment->status == 'confirmed') bg-success
                @elseif($appointment->status == 'canceled') bg-danger
                @elseif($appointment->status == 'done') bg-dark
                @else bg-warning
                @endif
            ">
                {{ strtoupper($appointment->status) }}
            </span>

        </div>

        {{-- ================= AÇÕES ================= --}}
        <div class="mt-3">

            {{-- AGENDADO --}}
            @if($appointment->status == 'scheduled')

                <a href="/appointments/{{ $appointment->id }}/confirm"
                   class="btn btn-sm btn-success">
                    Confirmar
                </a>

                <a href="/appointments/{{ $appointment->id }}/cancel"
                   class="btn btn-sm btn-danger">
                    Cancelar
                </a>

            @endif

            {{-- CONFIRMADO --}}
            @if($appointment->status == 'confirmed')

                <a href="/appointments/{{ $appointment->id }}/done"
                   class="btn btn-sm btn-primary">
                    Finalizar Atendimento
                </a>

                <a href="/appointments/{{ $appointment->id }}/cancel"
                   class="btn btn-sm btn-danger">
                    Cancelar
                </a>

            @endif

            {{-- FINALIZADO --}}
            @if($appointment->status == 'done')

                <span class="text-muted">
                    Atendimento finalizado
                </span>

            @endif

            {{-- CANCELADO --}}
            @if($appointment->status == 'canceled')

                <span class="text-danger">
                    Agendamento cancelado
                </span>

            @endif

        </div>

    </div>

</div>

@endforeach

@endsection