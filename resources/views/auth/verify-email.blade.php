<x-guest-layout>
    <div class="mb-4">
        <span class="eyebrow">Verificação de email</span>
        <h2 class="auth-title">Confirme seu endereço</h2>
        <p class="text-muted mb-0">Enviamos um link de verificação para seu email. Abra a mensagem para concluir o cadastro.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">Um novo link de verificação foi enviado.</div>
    @endif

    <div class="d-grid gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary btn-lg w-100">Reenviar email de verificação</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-dark w-100">Sair da conta</button>
        </form>
    </div>
</x-guest-layout>
