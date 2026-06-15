@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Segurança</span>
        <h1>Usuários</h1>
        <p>Gerencie acessos e perfis do sistema.</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">Novo usuário</a>
</div>

<div class="panel-card table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Email</th>
                <th>Perfil</th>
                <th>Vínculo</th>
                <th class="text-end">Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td class="fw-semibold">{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><span class="badge text-bg-light">{{ $user->role }}</span></td>
                    <td>{{ $user->professional?->name ?? $user->client?->name ?? '—' }}</td>
                    <td class="text-end">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        @if(!$user->is(auth()->user()))
                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Excluir este usuário?')">Excluir</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Nenhum usuário cadastrado.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
