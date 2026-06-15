<aside class="app-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="appSidebar">
    <div class="offcanvas-header d-lg-none">
        <h5 class="offcanvas-title">Navegação</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#appSidebar" aria-label="Fechar menu"></button>
    </div>

    <div class="sidebar-brand">
        @if($barbershop->logo_url)
            <img src="{{ $barbershop->logo_url }}" alt="{{ $barbershop->name }}">
        @else
            <div class="sidebar-logo-placeholder">AS</div>
        @endif
        <div>
            <strong>{{ $barbershop->name ?: 'Agenda Salão' }}</strong>
            <small>Gestão premium</small>
        </div>
    </div>

    <nav class="sidebar-nav">
        @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('clients.index') }}" class="{{ request()->routeIs('clients.*') ? 'active' : '' }}">Clientes</a>
            <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'active' : '' }}">Serviços</a>
            <a href="{{ route('professionals.index') }}" class="{{ request()->routeIs('professionals.*') ? 'active' : '' }}">Profissionais</a>
            <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}">Agendamentos</a>
            <a href="{{ route('agenda') }}" class="{{ request()->routeIs('agenda') ? 'active' : '' }}">Agenda visual</a>
            <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">Relatorios</a>
            <div class="sidebar-label">Administração</div>
            <a href="{{ route('settings.edit') }}" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">Meu salão</a>
            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">Usuários</a>
        @elseif(auth()->user()->hasRole('receptionist'))
            <a href="{{ route('agenda') }}" class="{{ request()->routeIs('agenda') ? 'active' : '' }}">Agenda visual</a>
            <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}">Agendamentos</a>
            <a href="{{ route('clients.index') }}" class="{{ request()->routeIs('clients.*') ? 'active' : '' }}">Clientes</a>
        @elseif(auth()->user()->hasRole('professional'))
            <a href="{{ route('professional.dashboard') }}" class="{{ request()->routeIs('professional.dashboard', 'professional.appointments.*') ? 'active' : '' }}">Minha agenda</a>
            <a href="{{ route('professional.performance') }}" class="{{ request()->routeIs('professional.performance') ? 'active' : '' }}">Meu desempenho</a>
        @else
            <a href="{{ route('client.dashboard') }}" class="{{ request()->routeIs('client.dashboard') ? 'active' : '' }}">Minha área</a>
            <a href="{{ route('client.appointments.index') }}" class="{{ request()->routeIs('client.appointments.index', 'client.appointments.show') ? 'active' : '' }}">Meus agendamentos</a>
            <a href="{{ route('client.appointments.create') }}" class="{{ request()->routeIs('client.appointments.create') ? 'active' : '' }}">Novo agendamento</a>
        @endif

        <div class="sidebar-label">Conta</div>
        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">Meu perfil</a>
        <a href="{{ route('public.home') }}" target="_blank" rel="noopener">Ver página pública</a>
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="sidebar-logout">
        @csrf
        <button type="submit">Sair do sistema</button>
    </form>
</aside>
