<?php
$cadastro = false;
$mostrarPerfil = false;
$ehInstrutor = $usuario['perfil'] === 'instrutor';

$icone = 'person-circle';
$titulo = 'Meu perfil';
$subtitulo = 'Confira e atualize os seus dados.';
$acoes = '<a href="' . url('simulado/historico') . '" class="btn btn-outline-success"><i class="bi bi-clock-history" aria-hidden="true"></i> Meu histórico</a>';
require __DIR__ . '/../partials/cabecalho.php';
?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-via sem-hover overflow-hidden text-center">
            <div class="faixa-pista" aria-hidden="true"></div>
            <div class="card-body p-4">
                <span class="avatar avatar-grande mb-3" aria-hidden="true"><?= e(iniciais($usuario['nome'] . ' ' . $usuario['sobrenome'])) ?></span>
                <h2 class="h5 text-break mb-1"><?= e($usuario['nome'] . ' ' . $usuario['sobrenome']) ?></h2>
                <span class="badge text-bg-<?= $ehInstrutor ? 'warning' : 'success' ?>">
                    <i class="bi bi-<?= $ehInstrutor ? 'person-video3' : 'mortarboard' ?>" aria-hidden="true"></i> <?= $ehInstrutor ? 'Instrutor' : 'Aluno' ?>
                </span>
                <dl class="dados-perfil text-start mt-4 mb-0">
                    <dt><i class="bi bi-envelope" aria-hidden="true"></i> E-mail</dt>
                    <dd class="text-break"><?= e($usuario['email']) ?></dd>
                    <dt><i class="bi bi-credit-card-2-front" aria-hidden="true"></i> CPF</dt>
                    <dd><?= e(formatar_cpf($usuario['cpf'])) ?></dd>
                    <dt><i class="bi bi-calendar-event" aria-hidden="true"></i> Nascimento</dt>
                    <dd class="mb-0"><?= formatar_data($usuario['data_nascimento']) ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card card-via sem-hover">
            <div class="card-body p-4">
                <h2 class="h5 mb-3"><i class="bi bi-pencil-square text-success" aria-hidden="true"></i> Editar dados</h2>
                <form method="post" action="<?= url('perfil/update') ?>" novalidate>
                    <?php require __DIR__ . '/../usuarios/_form.php'; ?>
                    <div class="mt-4">
                        <button class="btn btn-success"><i class="bi bi-check-lg" aria-hidden="true"></i> Salvar</button>
                        <a href="<?= url('home/index') ?>" class="btn btn-outline-secondary"><i class="bi bi-x-lg" aria-hidden="true"></i> Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
