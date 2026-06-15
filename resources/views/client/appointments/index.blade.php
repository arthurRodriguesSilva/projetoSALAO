@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Área do cliente</span>
        <h1>Meus agendamentos</h1>
        <p>Acompanhe seus horários e o status de cada atendimento.</p>
    </div>
    <a href="{{ route('client.appointments.create') }}" class="btn btn-primary">Marcar horário</a>
</div>

<div class="panel-card">
    @forelse($appointments as $appointment)
        <div class="appointment-row">
            <div class="appointment-date">
                <strong>{{ $appointment->appointment_date->format('d') }}</strong>
                <span>{{ $appointment->appointment_date->locale('pt_BR')->translatedFormat('M') }}</span>
            </div>
            <div class="flex-grow-1">
                <h2 class="h6 mb-1">{{ $appointment->service?->name }}</h2>
                <p class="mb-0 text-muted">
                    {{ substr($appointment->start_time, 0, 5) }}
                    com {{ $appointment->professional?->name }}
                    · R$ {{ number_format((float) ($appointment->price ?? $appointment->service?->price), 2, ',', '.') }}
                </p>
            </div>
            <span class="status-badge status-{{ $appointment->status }}">{{ $appointment->statusLabel() }}</span>
            <div class="record-actions">
                <a href="{{ route('client.appointments.show', $appointment) }}" class="btn btn-sm btn-outline-secondary">Detalhes</a>
                @if(in_array($appointment->status, ['scheduled', 'confirmed'], true))
                    <form action="{{ route('client.appointments.cancel', $appointment) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Cancelar este agendamento?')">Cancelar</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="empty-state">
            Você ainda não possui agendamentos.
            <a href="{{ route('client.appointments.create') }}">Marque seu primeiro horário.</a>
        </div>
    @endforelse
</div>
@endsection
