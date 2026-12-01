<?php
$icone = 'ui-checks';
$titulo = 'Novo formulário';
$subtitulo = 'Monte as perguntas na ordem que quiser.';
?>
<div class="row justify-content-center">
    <div class="col-lg-9">
        <?php require __DIR__ . '/../partials/cabecalho.php'; ?>
        <div class="card card-via sem-hover">
            <div class="card-body p-4">
                <form method="post" action="<?= url('formulario/store') ?>" novalidate>
                    <?php require __DIR__ . '/_form.php'; ?>
                </form>
            </div>
        </div>
    </div>
</div>
