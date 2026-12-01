<?php
$cadastro = true;
$mostrarPerfil = true;

$icone = 'person-plus';
$titulo = 'Novo usuário';
$subtitulo = 'Cadastre um aluno ou um instrutor.';
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <?php require __DIR__ . '/../partials/cabecalho.php'; ?>
        <div class="card card-via sem-hover">
            <div class="card-body p-4">
                <form method="post" action="<?= url('usuario/store') ?>" novalidate>
                    <?php require __DIR__ . '/_form.php'; ?>
                    <div class="mt-4">
                        <button class="btn btn-success"><i class="bi bi-check-lg" aria-hidden="true"></i> Salvar</button>
                        <a href="<?= url('usuario/index') ?>" class="btn btn-outline-secondary"><i class="bi bi-x-lg" aria-hidden="true"></i> Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
