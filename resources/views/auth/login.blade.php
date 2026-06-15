<x-guest-layout>
    <div class="mb-4">
        <span class="eyebrow">Acesso reservado</span>
        <h2 class="auth-title">Bem-vindo de volta</h2>
        <p class="text-muted mb-0">Entre para acompanhar sua agenda e seus atendimentos.</p>
    </div>

    <x-auth-session-status class="alert alert-success" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" class="form-control form-control-lg" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="seu@email.com">
            @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between gap-3">
                <label for="password" class="form-label">Senha</label>
                <a href="{{ route('password.request') }}" class="small">Esqueci minha senha</a>
            </div>
            <input id="password" class="form-control form-control-lg" type="password" name="password" required autocomplete="current-password" placeholder="Digite sua senha">
            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="form-check mb-4">
            <input id="remember" class="form-check-input" type="checkbox" name="remember">
            <label for="remember" class="form-check-label">Manter acesso neste dispositivo</label>
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100">Entrar no sistema</button>

        @if(config('services.google.client_id'))
            <div class="auth-divider"><span>ou</span></div>
            <a href="{{ route('google.redirect') }}" class="btn btn-outline-dark btn-lg w-100">Continuar com Google</a>
        @endif

        <p class="text-center text-muted mt-4 mb-0">
            Ainda não tem conta?
            <a href="{{ route('register') }}" class="fw-semibold">Cadastre-se</a>
        </p>
    </form>
</x-guest-layout>
