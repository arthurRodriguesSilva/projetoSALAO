@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Conta e segurança</span>
        <h1>Meu perfil</h1>
        <p>Atualize seus dados de acesso e mantenha sua conta protegida.</p>
    </div>
</div>

<div class="profile-grid">
    <div class="panel-card">
        @include('profile.partials.update-profile-information-form')
    </div>

    <div class="panel-card">
        @include('profile.partials.update-password-form')
    </div>

    <div class="panel-card profile-danger">
        @include('profile.partials.delete-user-form')
    </div>
</div>
@endsection
