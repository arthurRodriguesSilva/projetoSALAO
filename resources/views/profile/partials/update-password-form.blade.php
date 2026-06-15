<section>
    <header>
        <span class="eyebrow">Proteção</span>
        <h2 class="h5">Atualizar senha</h2>
        <p class="section-copy">Use uma senha longa e exclusiva para manter sua conta segura.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="mb-3">
            <label for="update_password_current_password" class="form-label">Senha atual</label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password">
            @foreach($errors->updatePassword->get('current_password') as $message)
                <div class="text-danger small mt-1">{{ $message }}</div>
            @endforeach
        </div>

        <div class="mb-3">
            <label for="update_password_password" class="form-label">Nova senha</label>
            <input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password">
            @foreach($errors->updatePassword->get('password') as $message)
                <div class="text-danger small mt-1">{{ $message }}</div>
            @endforeach
        </div>

        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label">Confirmar nova senha</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
            @foreach($errors->updatePassword->get('password_confirmation') as $message)
                <div class="text-danger small mt-1">{{ $message }}</div>
            @endforeach
        </div>

        <div class="d-flex align-items-center flex-wrap gap-3">
            <button class="btn btn-primary" type="submit">Atualizar senha</button>
            @if (session('status') === 'password-updated')
                <span class="text-success small">Senha atualizada.</span>
            @endif
        </div>
    </form>
</section>
