<div class="row justify-content-center">
    <div class="col-lg-8">
        <?php
        $icone = 'pencil-square';
        $titulo = 'Editar conteúdo';
        $subtitulo = 'Altere os dados do conteúdo.';
        require __DIR__ . '/../partials/cabecalho.php';
        ?>
        <form method="post" action="<?= url('conteudo/update/' . $conteudo['id']) ?>" class="card-via sem-hover p-4" novalidate>
            <?php require __DIR__ . '/_form.php'; ?>
        </form>
    </div>
</div>
