<?php
$cadastro = false;
$mostrarPerfil = (int) $usuario['id'] !== usuario_logado()['id']; // ninguém muda o próprio perfil
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-1">Editar usuário</h1>
        <p class="text-secondary">CPF <?= e(formatar_cpf($usuario['cpf'])) ?> · Nascimento <?= formatar_data($usuario['data_nascimento']) ?></p>
        <form method="post" action="<?= url('usuario/update/' . $usuario['id']) ?>" novalidate>
            <?php require __DIR__ . '/_form.php'; ?>
            <div class="mt-4">
                <button class="btn btn-success">Salvar</button>
                <a href="<?= url('usuario/index') ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
