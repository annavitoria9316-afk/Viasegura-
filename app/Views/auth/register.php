<?php $cadastro = true; $mostrarPerfil = false; ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-via sem-hover overflow-hidden">
            <div class="faixa-pista" aria-hidden="true"></div>
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <img src="<?= asset('img/logo.svg') ?>" alt="" width="72" height="72">
                </div>
                <?php
                $icone = 'person-plus';
                $titulo = 'Criar conta';
                $subtitulo = 'Leva menos de um minuto.';
                require __DIR__ . '/../partials/cabecalho.php';
                ?>
                <form method="post" action="<?= url('auth/store') ?>" novalidate>
                    <?php require __DIR__ . '/../usuarios/_form.php'; ?>
                    <button class="btn btn-success btn-lg w-100 mt-4"><i class="bi bi-person-check" aria-hidden="true"></i> Criar conta</button>
                </form>
                <p class="text-center mt-4 mb-0">Já tem conta? <a href="<?= url('auth/login') ?>" class="link-success fw-semibold">Entrar</a></p>
            </div>
        </div>
    </div>
</div>
