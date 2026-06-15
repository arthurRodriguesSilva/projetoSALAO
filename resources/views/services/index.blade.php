@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Catálogo</span>
        <h1>Serviços</h1>
        <p>Configure duração, preço e disponibilidade dos serviços oferecidos.</p>
    </div>
    <a href="{{ route('services.create') }}" class="btn btn-primary">Novo serviço</a>
</div>

<div class="row g-3">
    @forelse($services as $service)
        <div class="col-md-6 col-xl-4">
            <div class="record-card">
                <div class="d-flex justify-content-between gap-3">
                    <div>
                        <span class="status-badge {{ $service->active ? 'status-confirmed' : 'status-canceled' }}">
                            {{ $service->active ? 'Ativo' : 'Inativo' }}
                        </span>
                        <h2 class="mt-3">{{ $service->name }}</h2>
                    </div>
                    <strong class="service-price">R$ {{ number_format($service->price, 2, ',', '.') }}</strong>
                </div>
                <p>{{ $service->description ?: 'Sem descrição.' }}</p>
                <small>{{ $service->duration }} minutos</small>
                <div class="record-actions mt-3">
                    <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                    <form action="{{ route('services.destroy', $service) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Excluir este serviço?')">Excluir</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="panel-card empty-state">Nenhum serviço cadastrado.</div>
        </div>
    @endforelse
</div>
@endsection
