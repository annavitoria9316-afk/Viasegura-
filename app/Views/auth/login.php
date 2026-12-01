<div class="row justify-content-center">
    <div class="col-md-8 col-lg-5">
        <div class="card card-via sem-hover overflow-hidden">
            <div class="faixa-pista" aria-hidden="true"></div>
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <img src="<?= asset('img/logo.svg') ?>" alt="" width="72" height="72">
                </div>
                <?php
                $icone = 'box-arrow-in-right';
                $titulo = 'Entrar';
                $subtitulo = 'Que bom ver você por aqui!';
                require __DIR__ . '/../partials/cabecalho.php';
                ?>
                <form method="post" action="<?= url('auth/authenticate') ?>" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                            <input type="email" name="email" id="email" required autofocus autocomplete="username"
                                   class="form-control<?= campo_invalido($errors, 'email') ?>" value="<?= old($old, 'email') ?>">
                            <?= erro_campo($errors, 'email') ?>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="senha" class="form-label">Senha</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock" aria-hidden="true"></i></span>
                            <input type="password" name="senha" id="senha" class="form-control" required autocomplete="current-password">
                            <button type="button" class="btn btn-outline-secondary" data-mostrar-senha="senha" aria-label="Mostrar senha" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
                        </div>
                    </div>
                    <button class="btn btn-success btn-lg w-100"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar</button>
                </form>
                <p class="text-center mt-4 mb-0">Não tem conta? <a href="<?= url('auth/register') ?>" class="link-success fw-semibold">Criar conta</a></p>
            </div>
        </div>
    </div>
</div>
