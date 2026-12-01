<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-1 text-break"><?= e($formulario['titulo']) ?></h1>
        <p class="text-secondary mb-0">Total de respostas: <strong><?= count($respostas) ?></strong></p>
    </div>
    <div>
        <a href="<?= url('formulario/exportar/' . $formulario['id']) ?>" class="btn btn-success"><i class="bi bi-download"></i> Baixar CSV</a>
        <a href="<?= url('formulario/index') ?>" class="btn btn-outline-secondary">Voltar</a>
    </div>
</div>

<?php if ($respostas && $resumo): ?>
    <div class="row g-3 mb-4">
        <?php foreach ($resumo as $campo): ?>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h6 text-break"><?= e($campo['rotulo']) ?></h2>
                        <p class="small text-secondary"><?= $campo['total'] ?> responderam este campo</p>
                        <?php foreach ($campo['itens'] as $item): ?>
                            <div class="d-flex justify-content-between gap-2 small">
                                <span class="text-break"><?= e($item['opcao']) ?></span>
                                <span class="text-nowrap"><?= $item['quantidade'] ?> (<?= $item['porcentagem'] ?>%)</span>
                            </div>
                            <div class="progress mb-2" role="progressbar" aria-label="<?= e($item['opcao']) ?>"
                                 aria-valuenow="<?= $item['porcentagem'] ?>" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-success" style="width: <?= $item['porcentagem'] ?>%"></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (!$respostas): ?>
    <p class="text-center text-secondary py-4">Ninguém respondeu este formulário ainda.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Data</th>
                    <?php foreach ($campos as $c): ?>
                        <th><?= e($c['rotulo']) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($respostas as $r): ?>
                    <tr>
                        <td><?= e($r['nome']) ?></td>
                        <td class="text-nowrap"><?= formatar_data($r['enviado_em'], true) ?></td>
                        <?php foreach ($r['celulas'] as $celula): ?>
                            <td><?= $celula === '' ? '<span class="text-secondary">—</span>' : nl2br(e($celula)) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
