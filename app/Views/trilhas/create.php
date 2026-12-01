<div class="row justify-content-center">
    <div class="col-lg-8">
        <?php
        $icone = 'signpost-split';
        $titulo = 'Nova trilha';
        $subtitulo = 'Crie a trilha e depois escolha as aulas.';
        require __DIR__ . '/../partials/cabecalho.php';
        ?>
        <form method="post" action="<?= url('trilha/store') ?>" class="card-via sem-hover p-4" novalidate>
            <?php require __DIR__ . '/_form.php'; ?>
        </form>
    </div>
</div>
