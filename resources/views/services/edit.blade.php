@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Catálogo</span>
        <h1>Editar serviço</h1>
        <p>Atualize preço, duração e apresentação de {{ $service->name }}.</p>
    </div>
</div>

<form action="{{ route('services.update', $service) }}" method="POST" class="panel-card form-card">
    @csrf
    @method('PUT')

    <div class="row g-3">
        <div class="col-12">
            <label for="name" class="form-label">Nome do serviço</label>
            <input id="name" type="text" name="name" value="{{ old('name', $service->name) }}" class="form-control" required>
        </div>
        <div class="col-12">
            <label for="description" class="form-label">Descrição</label>
            <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $service->description) }}</textarea>
        </div>
        <div class="col-md-6">
            <label for="price" class="form-label">Preço</label>
            <div class="input-group">
                <span class="input-group-text">R$</span>
                <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $service->price) }}" class="form-control" required>
            </div>
        </div>
        <div class="col-md-6">
            <label for="duration" class="form-label">Duração em minutos</label>
            <input id="duration" type="number" min="1" name="duration" value="{{ old('duration', $service->duration) }}" class="form-control" required>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Atualizar serviço</button>
        <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
@endsection
