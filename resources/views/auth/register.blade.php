<x-guest-layout>
    <div class="mb-4">
        <span class="eyebrow">Área do cliente</span>
        <h2 class="auth-title">Crie sua conta</h2>
        <p class="text-muted mb-0">Agende seus serviços e acompanhe seus horários com facilidade.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label" for="name">Nome completo</label>
            <input id="name" class="form-control" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="phone">Telefone</label>
                <input id="phone" class="form-control" type="text" name="phone" value="{{ old('phone') }}" required autocomplete="tel">
                @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="email">Email</label>
                <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="password">Senha</label>
                <input id="password" class="form-control" type="password" name="password" required autocomplete="new-password">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="password_confirmation">Confirmar senha</label>
                <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password">
            </div>
        </div>
        @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

        <button class="btn btn-primary btn-lg w-100 mt-4" type="submit">Criar minha conta</button>
        <p class="text-center text-muted mt-4 mb-0">Já possui cadastro? <a href="{{ route('login') }}">Entrar</a></p>
    </form>
</x-guest-layout>
