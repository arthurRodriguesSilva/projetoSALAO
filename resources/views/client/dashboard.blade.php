@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Área do cliente</span>
        <h1>Olá, {{ $client->name }}</h1>
        <p>Gerencie seus próximos cuidados em um só lugar.</p>
    </div>
    <a href="{{ route('client.appointments.create') }}" class="btn btn-primary">Novo agendamento</a>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <div class="panel-card h-100">
            <div class="card-section-heading">
                <div>
                    <span class="eyebrow">Sua agenda</span>
                    <h2>Meus agendamentos</h2>
                </div>
            </div>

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
                        <h3 class="h6 mb-1">{{ $appointment->service?->name }}</h3>
                        <p class="mb-0 text-muted">{{ substr($appointment->start_time, 0, 5) }} com {{ $appointment->professional?->name }}</p>
                    </div>
                    <span class="status-badge status-{{ $appointment->status }}">{{ $statusLabel }}</span>
                    @if(in_array($appointment->status, ['scheduled', 'confirmed'], true))
                        <div class="record-actions">
                            <form action="{{ route('client.appointments.cancel', $appointment) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Cancelar este agendamento?')">Cancelar</button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <div class="empty-state">Você ainda não possui agendamentos.</div>
            @endforelse
        </div>
    </div>

    <div class="col-xl-4">
        <div class="panel-card contact-card h-100">
            <span class="eyebrow">Nosso espaço</span>
            <h2 class="h4">{{ $settings->name }}</h2>
            <p class="text-muted">{{ $settings->address ?: 'Endereço em atualização.' }}</p>
            @if($settings->directions_url)
                <a href="{{ $settings->directions_url }}" target="_blank" rel="noopener" class="btn btn-primary w-100">Como chegar</a>
            @endif
            @if($settings->whatsapp_url)
                <a href="{{ $settings->whatsapp_url }}" target="_blank" rel="noopener" class="btn btn-outline-success w-100 mt-2">Falar no WhatsApp</a>
            @endif
        </div>
    </div>
</div>

<div class="panel-card">
    <div class="card-section-heading">
        <div>
            <span class="eyebrow">Catálogo</span>
            <h2>Serviços disponíveis</h2>
        </div>
    </div>
    <div class="row g-3">
        @foreach($services as $service)
            <div class="col-md-6 col-xl-4">
                <div class="mini-service-card">
                    <div>
                        <strong>{{ $service->name }}</strong>
                        <small>{{ $service->duration }} minutos</small>
                    </div>
                    <span>R$ {{ number_format($service->price, 2, ',', '.') }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
