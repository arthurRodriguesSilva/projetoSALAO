@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Equipe</span>
        <h1>Profissionais</h1>
        <p>Gerencie especialidades, contatos e disponibilidade da equipe.</p>
    </div>
    <a href="{{ route('professionals.create') }}" class="btn btn-primary">Novo profissional</a>
</div>

<div class="row g-3">
    @forelse($professionals as $professional)
        <div class="col-md-6 col-xl-4">
            <div class="record-card">
                <div class="record-avatar">{{ strtoupper(substr($professional->name, 0, 1)) }}</div>
                <div class="flex-grow-1">
                    <span class="status-badge {{ $professional->active ? 'status-confirmed' : 'status-canceled' }}">
                        {{ $professional->active ? 'Ativo' : 'Inativo' }}
                    </span>
                    <h2 class="mt-3">{{ $professional->name }}</h2>
                    <p>{{ $professional->specialty }}</p>
                    <small>{{ $professional->phone ?: 'Telefone não informado' }}</small>
                </div>
                <div class="record-actions mt-3 w-100">
                    <a href="{{ route('professionals.performance', $professional) }}" class="btn btn-sm btn-primary">Desempenho</a>
                    <a href="{{ route('professionals.edit', $professional) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                    <form action="{{ route('professionals.destroy', $professional) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Excluir este profissional?')">Excluir</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="panel-card empty-state">Nenhum profissional cadastrado.</div>
        </div>
    @endforelse
</div>
@endsection
