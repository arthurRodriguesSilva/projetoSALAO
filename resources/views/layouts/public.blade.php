<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $barbershop->name ?: 'Agenda Salão' }}</title>
    @include('partials.theme-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="public-body">
    <nav class="navbar public-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('public.home') }}">
                @if($barbershop->logo_url)
                    <img src="{{ $barbershop->logo_url }}" alt="{{ $barbershop->name }}">
                @else
                    <span class="public-brand-placeholder">AS</span>
                @endif
                <strong>{{ $barbershop->name ?: 'Agenda Salão' }}</strong>
            </a>

            <div class="public-actions">
                <button type="button" class="theme-toggle" data-theme-toggle aria-label="Ativar modo claro">
                    <span data-theme-icon aria-hidden="true">☾</span>
                    <span class="d-none d-sm-inline" data-theme-label>Escuro</span>
                </button>
                @auth
                    <a href="{{ route(auth()->user()->homeRoute()) }}" class="btn btn-primary">Minha área</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-dark">Entrar</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Criar conta</a>
                @endauth
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="public-footer">
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <span>{{ $barbershop->name ?: 'Agenda Salão' }}</span>
            <span>Atendimento com hora marcada.</span>
        </div>
    </footer>
</body>
</html>
