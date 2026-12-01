<?php
use App\Validators\ConteudoValidator;

$total = count($aulas);
$porcentagem = $total > 0 ? intdiv($concluidas * 100, $total) : 0;
?>
<div class="row justify-content-center">
    <div class="col-lg-9">
        <?php
        $icone = $trilha['tema_nome'] === null ? 'signpost-split' : icone_tema($trilha['tema_nome']);
        $titulo = $trilha['titulo'];
        $acoes = '<a href="' . url('trilha/estudar') . '" class="btn btn-outline-secondary"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>';
        require __DIR__ . '/../partials/cabecalho.php';
        ?>

        <div class="card-via sem-hover p-3 p-md-4 mb-4">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <?php if ($trilha['tema_nome'] !== null): ?>
                    <span class="badge badge-tema text-wrap"><i class="bi bi-<?= icone_tema($trilha['tema_nome']) ?>" aria-hidden="true"></i> <?= e($trilha['tema_nome']) ?></span>
                <?php endif; ?>
                <?php if (!$trilha['publicada']): ?>
                    <span class="badge text-bg-secondary"><i class="bi bi-eye-slash" aria-hidden="true"></i> Rascunho</span>
                <?php endif; ?>
            </div>
            <?php if (($trilha['descricao'] ?? '') !== ''): ?>
                <p class="text-secondary text-break"><?= nl2br(e($trilha['descricao'])) ?></p>
            <?php endif; ?>
            <div class="progress mb-1" role="progressbar" aria-label="Progresso" aria-valuenow="<?= $porcentagem ?>" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar bg-success" style="width: <?= $porcentagem ?>%"></div>
            </div>
            <p class="small text-secondary mb-0"><?= $concluidas ?> de <?= $total ?> <?= $total === 1 ? 'aula concluída' : 'aulas concluídas' ?> (<?= $porcentagem ?>%)</p>
        </div>

        <?php if ($total > 0 && $concluidas === $total): ?>
            <div class="alert alert-success rounded-4 d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <span><i class="bi bi-trophy-fill" aria-hidden="true"></i> <strong>Parabéns!</strong> Você concluiu todas as aulas desta trilha.</span>
                <a href="<?= url('simulado/novo' . ($trilha['tema_id'] ? '?tema=' . (int) $trilha['tema_id'] : '')) ?>" class="btn btn-success"><i class="bi bi-pencil-square" aria-hidden="true"></i> Fazer simulado</a>
            </div>
        <?php endif; ?>

        <?php if (!$aulas): ?>
            <div class="card-via sem-hover estado-vazio">
                <i class="bi bi-collection-play" aria-hidden="true"></i>
                <p class="mb-0">Esta trilha ainda não tem aulas.</p>
            </div>
        <?php else: ?>
            <ol class="linha-tempo list-unstyled mb-0">
                <?php foreach ($aulas as $i => $a): ?>
                    <li class="<?= $a['concluida'] ? 'concluida' : '' ?>">
                        <span class="marco-aula" aria-hidden="true"><?php if ($a['concluida']): ?><i class="bi bi-check-lg"></i><?php else: ?><?= $i + 1 ?><?php endif; ?></span>
                        <div class="card-via sem-hover flex-grow-1 cabecalho-texto p-3 d-flex flex-wrap align-items-center gap-2">
                            <div class="aula-texto">
                                <a href="<?= url('conteudo/show/' . $a['conteudo_id']) ?>" class="link-success fw-bold text-break"><span class="visually-hidden">Aula <?= $i + 1 ?>: </span><?= e($a['titulo']) ?></a>
                                <span class="d-block small text-secondary"><i class="bi bi-<?= icone_tipo($a['tipo']) ?>" aria-hidden="true"></i> <?= e(ConteudoValidator::TIPOS[$a['tipo']]) ?></span>
                            </div>
                            <form method="post" action="<?= url('trilha/concluir/' . $a['id']) ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-<?= $a['concluida'] ? 'success' : 'outline-success' ?>" <?= $a['concluida'] ? 'data-bs-toggle="tooltip" title="Clique para desmarcar"' : '' ?>><i class="bi bi-<?= $a['concluida'] ? 'check-circle-fill' : 'circle' ?>" aria-hidden="true"></i> <?= $a['concluida'] ? 'Concluída' : 'Marcar como concluída' ?></button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    </div>
</div>
