@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Atendimentos</span>
        <h1>Agendamentos</h1>
        <p>Gerencie os horários registrados e o andamento de cada atendimento.</p>
    </div>
    <a href="{{ route('appointments.create') }}" class="btn btn-primary">Novo agendamento</a>
</div>

<div class="panel-card">
    @forelse($appointments as $appointment)
        @php
            $statusLabel = match ($appointment->status) {
                'confirmed' => 'Confirmado',
                'canceled' => 'Cancelado',
                'done' => 'Finalizado',
                default => 'Agendado',
            };
        @endphp
        <div class="appointment-row">
            <div class="appointment-date">
                <strong>{{ $appointment->appointment_date->format('d') }}</strong>
                <span>{{ $appointment->appointment_date->locale('pt_BR')->translatedFormat('M') }}</span>
            </div>
            <div class="flex-grow-1">
                <h2 class="h6 mb-1">{{ $appointment->client?->name ?: 'Sem cliente' }}</h2>
                <p class="mb-0 text-muted">
                    {{ substr($appointment->start_time, 0, 5) }}
                    · {{ $appointment->service?->name ?: 'Sem serviço' }}
                    · {{ $appointment->professional?->name ?: 'Sem profissional' }}
                </p>
            </div>
            <span class="status-badge status-{{ $appointment->status }}">{{ $statusLabel }}</span>
            <div class="record-actions">
                @if($appointment->status === 'scheduled')
                    <form action="{{ route('appointments.confirm', $appointment) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-sm btn-success" type="submit">Confirmar</button>
                    </form>
                @endif

                @if(in_array($appointment->status, ['scheduled', 'confirmed'], true))
                    <form action="{{ route('appointments.cancel', $appointment) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Cancelar</button>
                    </form>
                @endif

                @if(auth()->user()->hasRole('admin') && $appointment->status === 'confirmed')
                    <form action="{{ route('appointments.done', $appointment) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-sm btn-primary" type="submit">Finalizar</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="empty-state">Nenhum agendamento cadastrado.</div>
    @endforelse
</div>
@endsection
