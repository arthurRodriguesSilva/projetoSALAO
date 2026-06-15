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
<body class="app-body">
    <div class="app-shell">
        @include('layouts.sidebar')

        <div class="app-main">
            <header class="app-topbar">
                <button class="btn mobile-menu-button d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-label="Abrir menu">
                    <span aria-hidden="true">☰</span>
                    Menu
                </button>

                <div class="topbar-context ms-3 d-none d-md-block">
                    <small>Painel de controle</small>
                    <strong>{{ $barbershop->name ?: 'Agenda Salão' }}</strong>
                </div>

                <div class="ms-auto d-flex align-items-center gap-2 gap-md-3">
                    <button type="button" class="theme-toggle" data-theme-toggle aria-label="Ativar modo claro">
                        <span data-theme-icon aria-hidden="true">☾</span>
                        <span class="d-none d-md-inline" data-theme-label>Escuro</span>
                    </button>

                    <div class="text-end d-none d-sm-block">
                        <strong class="d-block">{{ auth()->user()->name }}</strong>
                        <small class="text-muted text-capitalize">{{ auth()->user()->role }}</small>
                    </div>
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                </div>
            </header>

            <main class="app-content">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Revise os campos abaixo:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
