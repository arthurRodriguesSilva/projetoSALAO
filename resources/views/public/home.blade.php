@extends('layouts.public')

@section('content')
<section class="public-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="eyebrow">Cuidado, estilo e pontualidade</span>
                <h1>{{ $settings->name ?: 'Agenda Salão' }}</h1>
                <p>{{ $settings->short_description ?: 'Escolha seu serviço, encontre o melhor horário e agende em poucos passos.' }}</p>
                <div class="d-flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route(auth()->user()->homeRoute()) }}" class="btn btn-primary btn-lg">Acessar minha área</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Agendar agora</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-dark btn-lg">Já sou cliente</a>
                    @endauth
                </div>
            </div>

            <div class="col-lg-5">
                <div class="public-contact-card">
                    @if($settings->logo_url)
                        <img src="{{ $settings->logo_url }}" class="public-logo" alt="{{ $settings->name }}">
                    @else
                        <div class="brand-placeholder mb-4">AS</div>
                    @endif
                    <span class="eyebrow">Visite nosso espaço</span>
                    <h2 class="h4">Onde estamos</h2>
                    <p class="text-muted">{{ $settings->address ?: 'Endereço em atualização.' }}</p>
                    @if($settings->directions_url)
                        <a href="{{ $settings->directions_url }}" target="_blank" rel="noopener" class="btn btn-primary w-100">Como chegar</a>
                    @endif
                    <div class="public-links">
                        @if($settings->whatsapp_url)<a href="{{ $settings->whatsapp_url }}" target="_blank" rel="noopener">WhatsApp</a>@endif
                        @if($settings->instagram_url)<a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener">Instagram</a>@endif
                        @if($settings->phone)<span>{{ $settings->phone }}</span>@endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="public-section">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Serviços</span>
            <h2>Escolha seu próximo cuidado</h2>
        </div>
        <div class="row g-4">
            @forelse($services as $service)
                <div class="col-md-6 col-lg-4">
                    <article class="service-card">
                        <span>{{ $service->duration }} minutos</span>
                        <h3>{{ $service->name }}</h3>
                        <p>{{ $service->description ?: 'Atendimento realizado por nossa equipe especializada.' }}</p>
                        <strong>R$ {{ number_format($service->price, 2, ',', '.') }}</strong>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">Os serviços serão publicados em breve.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="public-section public-section-muted">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Equipe</span>
            <h2>Profissionais que entendem seu estilo</h2>
        </div>
        <div class="row g-4">
            @forelse($professionals as $professional)
                <div class="col-sm-6 col-lg-3">
                    <div class="professional-card">
                        <div class="professional-avatar">{{ strtoupper(substr($professional->name, 0, 1)) }}</div>
                        <h3>{{ $professional->name }}</h3>
                        <p class="mb-0">{{ $professional->specialty }}</p>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">Nossa equipe será apresentada em breve.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
