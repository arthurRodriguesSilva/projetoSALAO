@extends('layouts.app')

@section('content')

<h1 class="mb-4">Agenda</h1>

@if($appointments->count() == 0)
    <div class="alert alert-warning">
        Nenhum agendamento para este dia.
    </div>
@endif

{{-- FILTRO --}}
<form method="GET" class="mb-4">

    <div class="d-flex gap-2 align-items-center">

        <input
            type="date"
            name="date"
            value="{{ $date }}"
            class="form-control"
            style="max-width: 200px;"
        >

        <button type="submit" class="btn btn-primary">
            Filtrar
        </button>

        <a href="/agenda" class="btn btn-secondary">
            Hoje
        </a>

    </div>

</form>

{{-- LISTA --}}
@foreach($appointments as $appointment)

    <div class="card mb-2 border-0 shadow-sm">

        <div class="card-body d-flex justify-content-between align-items-center">

            <div>

                <h5 class="mb-1 text-primary">
                    {{ $appointment->start_time }} - {{ $appointment->client->name ?? 'Sem cliente' }}
                </h5>

                <small class="text-muted">
                    {{ $appointment->professional->name ?? 'Sem profissional' }} |
                    {{ $appointment->service->name ?? 'Sem serviço' }}
                </small>

            </div>

            <div class="text-end">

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

                <div class="mt-2">

                    <a href="/appointments/{{ $appointment->id }}/confirm" class="btn btn-sm btn-success">
                        Confirmar
                    </a>

                    <a href="/appointments/{{ $appointment->id }}/cancel" class="btn btn-sm btn-danger">
                        Cancelar
                    </a>

                    <a href="/appointments/{{ $appointment->id }}/done" class="btn btn-sm btn-primary">
                        Finalizar
                    </a>

                </div>

            </div>

        </div>

    </div>

@endforeach

@endsection     