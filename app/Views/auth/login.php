<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-4">Entrar</h1>
                <form method="post" action="<?= url('auth/authenticate') ?>" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" name="email" id="email" required autofocus
                               class="form-control<?= campo_invalido($errors, 'email') ?>" value="<?= old($old, 'email') ?>">
                        <?= erro_campo($errors, 'email') ?>
                    </div>
                    <div class="mb-3">
                        <label for="senha" class="form-label">Senha</label>
                        <input type="password" name="senha" id="senha" class="form-control" required>
                    </div>
                    <button class="btn btn-success w-100">Entrar</button>
                </form>
                <p class="mt-3 mb-0">Não tem conta? <a href="<?= url('auth/register') ?>">Criar conta</a></p>
            </div>
        </div>
    </div>
</div>
