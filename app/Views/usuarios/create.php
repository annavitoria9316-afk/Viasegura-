<?php $cadastro = true; $mostrarPerfil = true; ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-4">Novo usuário</h1>
        <form method="post" action="<?= url('usuario/store') ?>" novalidate>
            <?php require __DIR__ . '/_form.php'; ?>
            <div class="mt-4">
                <button class="btn btn-success">Salvar</button>
                <a href="<?= url('usuario/index') ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
