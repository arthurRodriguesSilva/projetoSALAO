@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Relacionamento</span>
        <h1>Clientes</h1>
        <p>Consulte contatos e mantenha os dados dos clientes atualizados.</p>
    </div>
    <a href="{{ route('clients.create') }}" class="btn btn-primary">Novo cliente</a>
</div>

<div class="row g-3">
    @forelse($clients as $client)
        <div class="col-md-6 col-xl-4">
            <div class="record-card">
                <div class="record-avatar">{{ strtoupper(substr($client->name, 0, 1)) }}</div>
                <div class="flex-grow-1">
                    <h2>{{ $client->name }}</h2>
                    <p>{{ $client->phone ?: 'Telefone não informado' }}</p>
                    <small>{{ $client->email ?: 'Email não informado' }}</small>
                </div>
                <div class="record-actions mt-3 w-100">
                    <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                    @if(auth()->user()->hasRole('admin'))
                        <form action="{{ route('clients.destroy', $client) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Excluir este cliente?')">Excluir</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="panel-card empty-state">Nenhum cliente cadastrado.</div>
        </div>
    @endforelse
</div>
@endsection
