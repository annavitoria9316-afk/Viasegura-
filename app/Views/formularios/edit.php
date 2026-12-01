<div class="row justify-content-center">
    <div class="col-lg-9">
        <h1 class="h3 mb-4">Editar formulário</h1>
        <form method="post" action="<?= url('formulario/update/' . $formulario['id']) ?>" novalidate>
            <?php require __DIR__ . '/_form.php'; ?>
        </form>
    </div>
</div>
