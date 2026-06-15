@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Relacionamento</span>
        <h1>Editar cliente</h1>
        <p>Atualize as informações de {{ $client->name }}.</p>
    </div>
</div>

<form action="{{ route('clients.update', $client) }}" method="POST" class="panel-card form-card">
    @csrf
    @method('PUT')

    <div class="row g-3">
        <div class="col-12">
            <label for="name" class="form-label">Nome completo</label>
            <input id="name" type="text" name="name" value="{{ old('name', $client->name) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="phone" class="form-label">Telefone</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone', $client->phone) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $client->email) }}" class="form-control">
        </div>
        <div class="col-md-6">
            <label for="birth_date" class="form-label">Data de nascimento</label>
            <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date', $client->birth_date?->format('Y-m-d')) }}" class="form-control">
        </div>
        <div class="col-12">
            <label for="notes" class="form-label">Observações</label>
            <textarea id="notes" name="notes" class="form-control" rows="4">{{ old('notes', $client->notes) }}</textarea>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Atualizar cliente</button>
        <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
@endsection
