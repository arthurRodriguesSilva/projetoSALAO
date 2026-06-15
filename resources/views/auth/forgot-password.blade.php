<x-guest-layout>
    <div class="mb-4">
        <span class="eyebrow">Recuperação de acesso</span>
        <h2 class="auth-title">Esqueceu sua senha?</h2>
        <p class="text-muted mb-0">Informe seu email e enviaremos um link seguro para criar uma nova senha.</p>
    </div>

    <x-auth-session-status class="alert alert-success" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-4">
            <label for="email" class="form-label">Email</label>
            <input id="email" class="form-control form-control-lg" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100">Enviar link de recuperação</button>
        <a href="{{ route('login') }}" class="btn btn-outline-dark w-100 mt-3">Voltar ao login</a>
    </form>
</x-guest-layout>
