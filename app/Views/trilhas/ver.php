<?php
use App\Validators\ConteudoValidator;

$icones = ['videoaula' => 'play-btn', 'dica' => 'lightbulb', 'artigo' => 'file-earmark-text'];
$total = count($aulas);
$porcentagem = $total > 0 ? intdiv($concluidas * 100, $total) : 0;
?>
<div class="row justify-content-center">
    <div class="col-lg-9">
        <?php if ($trilha['tema_nome'] !== null): ?>
            <span class="badge text-bg-success mb-2"><?= e($trilha['tema_nome']) ?></span>
        <?php endif; ?>
        <?php if (!$trilha['publicada']): ?>
            <span class="badge text-bg-secondary mb-2">Rascunho</span>
        <?php endif; ?>
        <h1 class="h3 text-break"><?= e($trilha['titulo']) ?></h1>
        <p class="text-secondary text-break"><?= nl2br(e($trilha['descricao'])) ?></p>

        <div class="progress mb-1" role="progressbar" aria-label="Progresso" aria-valuenow="<?= $porcentagem ?>" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar bg-success" style="width: <?= $porcentagem ?>%"></div>
        </div>
        <p class="small text-secondary"><?= $concluidas ?> de <?= $total ?> <?= $total === 1 ? 'aula concluída' : 'aulas concluídas' ?></p>

        <?php if ($total > 0 && $concluidas === $total): ?>
            <div class="alert alert-success d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <span><i class="bi bi-trophy"></i> <strong>Parabéns!</strong> Você concluiu todas as aulas desta trilha.</span>
                <a href="<?= url('simulado/novo') ?>" class="btn btn-success">Fazer simulado</a>
            </div>
        <?php endif; ?>

        <?php if (!$aulas): ?>
            <p class="text-center text-secondary py-4">Esta trilha ainda não tem aulas.</p>
        <?php endif; ?>
        <ul class="list-group mb-4">
            <?php foreach ($aulas as $i => $a): ?>
                <li class="list-group-item d-flex flex-wrap align-items-center gap-2">
                    <i class="bi bi-<?= $icones[$a['tipo']] ?> fs-4 text-success" title="<?= e(ConteudoValidator::TIPOS[$a['tipo']]) ?>"></i>
                    <a href="<?= url('conteudo/show/' . $a['conteudo_id']) ?>" class="link-success flex-grow-1 text-break w-50"><?= $i + 1 ?>. <?= e($a['titulo']) ?></a>
                    <form method="post" action="<?= url('trilha/concluir/' . $a['id']) ?>" class="ms-auto">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-<?= $a['concluida'] ? 'success' : 'outline-success' ?>"><?= $a['concluida'] ? 'Concluída ✓' : 'Marcar como concluída' ?></button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>

        <a href="<?= url('trilha/estudar') ?>" class="btn btn-outline-secondary">Voltar</a>
    </div>
</div>
