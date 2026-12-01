<h1 class="h3 mb-4">Trilhas de aulas</h1>

<?php if (!$trilhas): ?>
    <p class="text-center text-secondary py-4">Nenhuma trilha disponível no momento.</p>
<?php endif; ?>

<div class="row g-3">
    <?php foreach ($trilhas as $t):
        $total = (int) $t['total_aulas'];
        $feitas = (int) $t['concluidas'];
        $porcentagem = $total > 0 ? intdiv($feitas * 100, $total) : 0;
    ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <?php if ($t['tema_nome'] !== null): ?>
                            <span class="badge text-bg-success"><?= e($t['tema_nome']) ?></span>
                        <?php endif; ?>
                        <span class="small text-secondary"><?= $total ?> <?= $total === 1 ? 'aula' : 'aulas' ?></span>
                    </div>
                    <h2 class="h5 text-break"><?= e($t['titulo']) ?></h2>
                    <p class="text-secondary text-break"><?= e(mb_strimwidth($t['descricao'] ?? '', 0, 150, '...')) ?></p>
                    <div class="mt-auto">
                        <div class="progress mb-1" role="progressbar" aria-label="Progresso" aria-valuenow="<?= $porcentagem ?>" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar bg-success" style="width: <?= $porcentagem ?>%"></div>
                        </div>
                        <p class="small text-secondary"><?= $feitas ?> de <?= $total ?> <?= $total === 1 ? 'aula' : 'aulas' ?></p>
                        <a href="<?= url('trilha/ver/' . $t['id']) ?>" class="btn btn-success"><i class="bi bi-book"></i> Estudar</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
