<x-guest-layout>
    <div class="mb-4">
        <span class="eyebrow">Área segura</span>
        <h2 class="auth-title">Confirme sua senha</h2>
        <p class="text-muted mb-0">Por segurança, confirme sua senha antes de continuar.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="mb-4">
            <label for="password" class="form-label">Senha</label>
            <input id="password" class="form-control form-control-lg" type="password" name="password" required autocomplete="current-password">
            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100">Confirmar e continuar</button>
    </form>
</x-guest-layout>
