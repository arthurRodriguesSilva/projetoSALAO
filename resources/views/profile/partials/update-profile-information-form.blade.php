<section>
    <header>
        <span class="eyebrow">Dados pessoais</span>
        <h2 class="h5">Informações do perfil</h2>
        <p class="section-copy">Atualize os dados usados para acessar o sistema e receber confirmações.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label for="name" class="form-label">Nome</label>
            <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @foreach($errors->get('name') as $message)
                <div class="text-danger small mt-1">{{ $message }}</div>
            @endforeach
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @foreach($errors->get('email') as $message)
                <div class="text-danger small mt-1">{{ $message }}</div>
            @endforeach
        </div>

        @if($user->hasRole('client'))
            <div class="mb-3">
                <label for="phone" class="form-label">WhatsApp</label>
                <input id="phone" name="phone" type="tel" class="form-control"
                    value="{{ old('phone', $user->client?->phone) }}" required autocomplete="tel">
                <div class="form-text">Use o DDD. Exemplo: (11) 99999-9999.</div>
                @foreach($errors->get('phone') as $message)
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @endforeach
            </div>
        @endif

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="auth-note mb-3">
                Seu e-mail ainda não foi verificado.
                <button form="send-verification" class="btn btn-link p-0 align-baseline">Reenviar verificação</button>
            </div>
        @endif

        <div class="d-flex align-items-center flex-wrap gap-3">
            <button class="btn btn-primary" type="submit">Salvar perfil</button>
            @if (session('status') === 'profile-updated')
                <span class="text-success small">Dados salvos.</span>
            @endif
        </div>
    </form>
</section>
