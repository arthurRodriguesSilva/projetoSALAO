@extends('layouts.app')

@section('content')
<div class="booking-success">
    <div class="booking-success-icon" aria-hidden="true">✓</div>
    <span class="eyebrow">Agendamento concluído</span>
    <h1>Seu horário foi reservado</h1>
    <p>As confirmações foram colocadas na fila de envio. Você pode acompanhar o status abaixo.</p>

    <div class="booking-summary">
        <div><span>Serviço</span><strong>{{ $appointment->service->name }}</strong></div>
        <div><span>Profissional</span><strong>{{ $appointment->professional->name }}</strong></div>
        <div><span>Data</span><strong>{{ $appointment->appointment_date->format('d/m/Y') }}</strong></div>
        <div><span>Horário</span><strong>{{ substr($appointment->start_time, 0, 5) }}</strong></div>
        <div><span>Valor</span><strong>R$ {{ number_format((float) ($appointment->price ?? $appointment->service->price), 2, ',', '.') }}</strong></div>
        <div><span>Status</span><strong>{{ $appointment->statusLabel() }}</strong></div>
    </div>

    <div class="notification-status">
        <span class="{{ $appointment->confirmation_email_sent_at ? 'sent' : '' }}">
            E-mail: {{ $appointment->confirmation_email_sent_at ? 'enviado' : 'aguardando envio' }}
        </span>
        <span class="{{ $appointment->confirmation_whatsapp_sent_at ? 'sent' : '' }}">
            WhatsApp: {{ $appointment->confirmation_whatsapp_sent_at ? 'enviado' : 'aguardando envio' }}
        </span>
    </div>

    @if($settings->address)
        <p class="booking-address">{{ $settings->address }}</p>
    @endif

    <div class="d-flex flex-wrap justify-content-center gap-2">
        <a href="{{ route('client.appointments.index') }}" class="btn btn-primary">Meus agendamentos</a>
        <a href="{{ route('client.appointments.create') }}" class="btn btn-outline-secondary">Marcar outro horário</a>
    </div>
</div>
@endsection
