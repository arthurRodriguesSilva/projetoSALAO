<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $barbershop->name ?: 'Agenda Salão' }}</title>
    @include('partials.theme-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-body">
    <button type="button" class="theme-toggle theme-toggle-floating" data-theme-toggle aria-label="Ativar modo claro">
        <span data-theme-icon aria-hidden="true">☾</span>
        <span data-theme-label>Escuro</span>
    </button>

    <main class="auth-shell">
        <section class="auth-showcase">
            <a href="{{ route('public.home') }}" class="auth-brand">
                @if($barbershop->logo_url)
                    <img src="{{ $barbershop->logo_url }}" alt="{{ $barbershop->name }}">
                @else
                    <span>AS</span>
                @endif
                <strong>{{ $barbershop->name ?: 'Agenda Salão' }}</strong>
            </a>

            <div class="auth-copy">
                <span class="eyebrow">Excelência em cada detalhe</span>
                <h1>Gestão à altura da sua barbearia.</h1>
                <p>Agenda, equipe e serviços reunidos em uma experiência discreta, moderna e profissional.</p>
            </div>

            <div class="auth-feature-grid">
                <div><strong>Agenda precisa</strong><small>Horários organizados com clareza.</small></div>
                <div><strong>Acesso seguro</strong><small>Cada perfil vê somente o necessário.</small></div>
            </div>
        </section>

        <section class="auth-form-panel">
            <div class="auth-card">
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                {{ $slot }}
            </div>
        </section>
    </main>
</body>
</html>
