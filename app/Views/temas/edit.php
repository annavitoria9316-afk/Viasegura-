<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-4">Editar tema</h1>
        <form method="post" action="<?= url('tema/update/' . $tema['id']) ?>" novalidate>
            <?php require __DIR__ . '/_form.php'; ?>
        </form>
    </div>
</div>
