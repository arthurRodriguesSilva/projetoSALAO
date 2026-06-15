@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Segurança</span>
        <h1>{{ $user ? 'Editar usuário' : 'Novo usuário' }}</h1>
    </div>
</div>

<form action="{{ $user ? route('users.update', $user) : route('users.store') }}" method="POST" class="panel-card">
    @csrf
    @if($user) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nome</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user?->name) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user?->email) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Perfil</label>
            <select name="role" id="role" class="form-select" required>
                @foreach($roles as $role)
                    <option value="{{ $role }}" @selected(old('role', $user?->role ?? 'client') === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6" data-role-field="professional">
            <label class="form-label">Profissional vinculado</label>
            <select name="professional_id" class="form-select">
                <option value="">Selecione</option>
                @foreach($professionals as $professional)
                    <option value="{{ $professional->id }}" @selected(old('professional_id', $user?->professional?->id) == $professional->id)>{{ $professional->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6" data-role-field="client">
            <label class="form-label">Cliente existente (opcional)</label>
            <select name="client_id" class="form-select">
                <option value="">Criar perfil automaticamente</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" @selected(old('client_id', $user?->client?->id) == $client->id)>{{ $client->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Senha {{ $user ? '(deixe em branco para manter)' : '' }}</label>
            <input type="password" name="password" class="form-control" @required(!$user)>
        </div>
        <div class="col-md-6">
            <label class="form-label">Confirmar senha</label>
            <input type="password" name="password_confirmation" class="form-control" @required(!$user)>
        </div>
    </div>

    <button class="btn btn-primary mt-4" type="submit">Salvar usuário</button>
</form>

<script>
    const roleSelect = document.getElementById('role');
    const toggleRoleFields = () => {
        document.querySelectorAll('[data-role-field]').forEach((field) => {
            field.classList.toggle('d-none', field.dataset.roleField !== roleSelect.value);
        });
    };
    roleSelect.addEventListener('change', toggleRoleFields);
    toggleRoleFields();
</script>
@endsection
