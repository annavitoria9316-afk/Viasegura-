<?php
$cadastro = false;
$mostrarPerfil = (int) $usuario['id'] !== usuario_logado()['id']; // ninguém muda o próprio perfil

$icone = 'person-gear';
$titulo = 'Editar usuário';
$subtitulo = 'CPF ' . formatar_cpf($usuario['cpf']) . ' · Nascimento ' . formatar_data($usuario['data_nascimento']);
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <?php require __DIR__ . '/../partials/cabecalho.php'; ?>
        <div class="card card-via sem-hover">
            <div class="card-body p-4">
                <form method="post" action="<?= url('usuario/update/' . $usuario['id']) ?>" novalidate>
                    <?php require __DIR__ . '/_form.php'; ?>
                    <div class="mt-4">
                        <button class="btn btn-success"><i class="bi bi-check-lg" aria-hidden="true"></i> Salvar</button>
                        <a href="<?= url('usuario/index') ?>" class="btn btn-outline-secondary"><i class="bi bi-x-lg" aria-hidden="true"></i> Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
