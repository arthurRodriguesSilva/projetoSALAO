@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Equipe</span>
        <h1>Editar profissional</h1>
        <p>Atualize os dados profissionais de {{ $professional->name }}.</p>
    </div>
</div>

<form action="{{ route('professionals.update', $professional) }}" method="POST" class="panel-card form-card">
    @csrf
    @method('PUT')

    <div class="row g-3">
        <div class="col-12">
            <label for="name" class="form-label">Nome completo</label>
            <input id="name" type="text" name="name" value="{{ old('name', $professional->name) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="phone" class="form-label">Telefone</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone', $professional->phone) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $professional->email) }}" class="form-control">
        </div>
        <div class="col-md-8">
            <label for="specialty" class="form-label">Especialidade</label>
            <input id="specialty" type="text" name="specialty" value="{{ old('specialty', $professional->specialty) }}" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label for="commission_percentage" class="form-label">Comissão (%)</label>
            <input id="commission_percentage" type="number" step="0.01" min="0" max="100" name="commission_percentage" value="{{ old('commission_percentage', $professional->commission_percentage) }}" class="form-control" required>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Atualizar profissional</button>
        <a href="{{ route('professionals.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
@endsection
