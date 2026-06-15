<section>
    <header>
        <span class="eyebrow">Zona de risco</span>
        <h2 class="h5">Excluir conta</h2>
        <p class="section-copy mb-3">Esta ação remove permanentemente sua conta e não pode ser desfeita.</p>
    </header>

    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
        Excluir minha conta
    </button>

    <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="deleteAccountModalLabel">Confirmar exclusão</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>

                    <div class="modal-body">
                        <p class="text-muted">Digite sua senha para confirmar a exclusão permanente da conta.</p>
                        <label for="delete_account_password" class="form-label">Senha</label>
                        <input id="delete_account_password" name="password" type="password" class="form-control" autocomplete="current-password">
                        @foreach($errors->userDeletion->get('password') as $message)
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @endforeach
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Excluir permanentemente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
