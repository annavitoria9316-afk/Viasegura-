<div class="row justify-content-center">
    <div class="col-lg-9">
        <h1 class="h3 mb-4">Editar questão</h1>
        <form method="post" action="<?= url('questao/update/' . $questao['id']) ?>" novalidate>
            <?php require __DIR__ . '/_form.php'; ?>
            <div class="mt-4">
                <button class="btn btn-success">Salvar</button>
                <a href="<?= url('questao/index') ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
