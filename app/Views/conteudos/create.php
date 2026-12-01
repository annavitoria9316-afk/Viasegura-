<div class="row justify-content-center">
    <div class="col-lg-8">
        <?php
        $icone = 'journal-plus';
        $titulo = $title;
        $subtitulo = 'Preencha os dados do conteúdo.';
        require __DIR__ . '/../partials/cabecalho.php';
        ?>
        <form method="post" action="<?= url('conteudo/store') ?>" class="card-via sem-hover p-4" novalidate>
            <?php require __DIR__ . '/_form.php'; ?>
        </form>
    </div>
</div>
