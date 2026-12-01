<?php
$icone = 'tags';
$titulo = 'Novo tema';
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <?php require __DIR__ . '/../partials/cabecalho.php'; ?>
        <div class="card card-via sem-hover">
            <div class="card-body p-4">
                <form method="post" action="<?= url('tema/store') ?>" novalidate>
                    <?php require __DIR__ . '/_form.php'; ?>
                </form>
            </div>
        </div>
    </div>
</div>
