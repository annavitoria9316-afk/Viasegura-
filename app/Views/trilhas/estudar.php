<?php
$icone = 'signpost-split';
$titulo = 'Trilhas de aulas';
$subtitulo = 'Siga as aulas em ordem e acompanhe o seu progresso.';
require __DIR__ . '/../partials/cabecalho.php';
?>

<?php if (!$trilhas): ?>
    <div class="card-via sem-hover estado-vazio">
        <i class="bi bi-signpost-split" aria-hidden="true"></i>
        <p>Nenhuma trilha disponível no momento.</p>
        <a href="<?= url('conteudo/index') ?>" class="btn btn-success"><i class="bi bi-journal-text" aria-hidden="true"></i> Ver os conteúdos</a>
    </div>
<?php endif; ?>

<div class="row g-3">
    <?php foreach ($trilhas as $t):
        $total = (int) $t['total_aulas'];
        $feitas = (int) $t['concluidas'];
        $porcentagem = $total > 0 ? intdiv($feitas * 100, $total) : 0;
        $completa = $total > 0 && $feitas === $total;
    ?>
        <div class="col-md-6 col-lg-4 revelar">
            <a href="<?= url('trilha/ver/' . $t['id']) ?>" class="card-via d-flex flex-column h-100 p-4 text-reset text-decoration-none">
                <span class="d-flex align-items-center gap-3 mb-3">
                    <span class="icone-redondo icone-grande"><i class="bi bi-<?= $completa ? 'trophy' : ($t['tema_nome'] === null ? 'signpost-split' : icone_tema($t['tema_nome'])) ?>" aria-hidden="true"></i></span>
                    <span class="cabecalho-texto">
                        <?php if ($t['tema_nome'] !== null): ?>
                            <span class="badge badge-tema text-wrap"><?= e($t['tema_nome']) ?></span>
                        <?php endif; ?>
                        <span class="d-block small text-secondary"><i class="bi bi-collection-play" aria-hidden="true"></i> <?= $total ?> <?= $total === 1 ? 'aula' : 'aulas' ?></span>
                    </span>
                </span>
                <span class="d-block h5 text-break"><?= e($t['titulo']) ?></span>
                <span class="d-block text-secondary text-break mb-3"><?= e(mb_strimwidth($t['descricao'] ?? '', 0, 150, '...')) ?></span>
                <span class="d-block mt-auto">
                    <span class="progress mb-1" role="progressbar" aria-label="Progresso" aria-valuenow="<?= $porcentagem ?>" aria-valuemin="0" aria-valuemax="100">
                        <span class="progress-bar bg-success" style="width: <?= $porcentagem ?>%"></span>
                    </span>
                    <span class="d-block small text-secondary mb-2"><?= $feitas ?> de <?= $total ?> <?= $total === 1 ? 'aula concluída' : 'aulas concluídas' ?> (<?= $porcentagem ?>%)</span>
                    <span class="texto-destaque fw-bold"><?= $completa ? 'Rever trilha' : ($feitas > 0 ? 'Continuar' : 'Começar') ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                </span>
            </a>
        </div>
    <?php endforeach; ?>
</div>
