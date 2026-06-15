@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Agenda</span>
        <h1>Novo agendamento</h1>
        <p>Organize cliente, profissional, serviço e horário em um único registro.</p>
    </div>
</div>

<form action="{{ route('appointments.store') }}" method="POST" class="panel-card form-card">
    @csrf

    <div class="row g-3">
        <div class="col-md-6">
            <label for="professional_id" class="form-label">Profissional</label>
            <select id="professional_id" name="professional_id" class="form-select" required>
                @foreach($professionals as $professional)
                    <option value="{{ $professional->id }}" @selected(old('professional_id') == $professional->id)>
                        {{ $professional->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label for="client_id" class="form-label">Cliente</label>
            <select id="client_id" name="client_id" class="form-select" required>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>
                        {{ $client->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label for="service_id" class="form-label">Serviço</label>
            <select id="service_id" name="service_id" class="form-select" required>
                @foreach($services as $service)
                    <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>
                        {{ $service->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label for="appointment_date" class="form-label">Data</label>
            <input id="appointment_date" type="date" name="appointment_date" value="{{ old('appointment_date') }}" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label for="start_time" class="form-label">Hora de início</label>
            <input id="start_time" type="time" name="start_time" value="{{ old('start_time') }}" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label for="end_time" class="form-label">Hora de término</label>
            <input id="end_time" type="time" name="end_time" value="{{ old('end_time') }}" class="form-control" required>
        </div>
        <div class="col-12">
            <label for="notes" class="form-label">Observações</label>
            <textarea id="notes" name="notes" class="form-control" rows="4">{{ old('notes') }}</textarea>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Salvar agendamento</button>
        <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
@endsection
