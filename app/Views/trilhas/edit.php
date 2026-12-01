<div class="row justify-content-center">
    <div class="col-lg-8">
        <?php
        $icone = 'pencil-square';
        $titulo = 'Editar trilha';
        $subtitulo = 'Altere os dados da trilha.';
        require __DIR__ . '/../partials/cabecalho.php';
        ?>
        <form method="post" action="<?= url('trilha/update/' . $trilha['id']) ?>" class="card-via sem-hover p-4" novalidate>
            <?php require __DIR__ . '/_form.php'; ?>
        </form>
    </div>
</div>
