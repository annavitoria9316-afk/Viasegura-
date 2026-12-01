<div class="row justify-content-center">
    <div class="col-lg-9">
        <h1 class="h3 mb-4">Nova questão</h1>
        <form method="post" action="<?= url('questao/store') ?>" novalidate>
            <?php require __DIR__ . '/_form.php'; ?>
            <div class="mt-4">
                <button class="btn btn-success">Salvar</button>
                <a href="<?= url('questao/index') ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
