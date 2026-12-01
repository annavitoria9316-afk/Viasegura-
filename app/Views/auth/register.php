<?php $cadastro = true; $mostrarPerfil = false; ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-4">Criar conta</h1>
                <form method="post" action="<?= url('auth/store') ?>" novalidate>
                    <?php require __DIR__ . '/../usuarios/_form.php'; ?>
                    <button class="btn btn-success mt-4">Criar conta</button>
                </form>
                <p class="mt-3 mb-0">Já tem conta? <a href="<?= url('auth/login') ?>">Entrar</a></p>
            </div>
        </div>
    </div>
</div>
