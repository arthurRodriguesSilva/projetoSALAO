@extends('layouts.app')

@section('content')

<h1 class="mb-4">Novo Agendamento</h1>

<form action="/appointments" method="POST" class="card p-4 shadow-sm">

    @csrf

    <div class="mb-3">
        <label class="form-label">Profissional</label>

        <select name="professional_id" class="form-select">
            @foreach($professionals as $professional)
                <option value="{{ $professional->id }}">
                    {{ $professional->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Cliente</label>

        <select name="client_id" class="form-select">
            @foreach($clients as $client)
                <option value="{{ $client->id }}">
                    {{ $client->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Serviço</label>

        <select name="service_id" class="form-select">
            @foreach($services as $service)
                <option value="{{ $service->id }}">
                    {{ $service->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Data</label>

        <input
            type="date"
            name="appointment_date"
            class="form-control"
        >
    </div>

    <div class="mb-3">
        <label class="form-label">Hora início</label>

        <input
            type="time"
            name="start_time"
            class="form-control"
        >
    </div>

    <div class="mb-3">
        <label class="form-label">Hora fim</label>

        <input
            type="time"
            name="end_time"
            class="form-control"
        >
    </div>

    <button type="submit" class="btn btn-primary">
        Salvar Agendamento
    </button>

</form>

@endsection