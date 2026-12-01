<?php
$ultima = $respostas ? max(array_column($respostas, 'enviado_em')) : null;

// Números do topo: [cor, ícone, título, valor]
$cards = [
    ['', 'chat-dots', 'Respostas', (string) count($respostas)],
    ['icone-azul', 'list-check', 'Perguntas', (string) count($campos)],
    ['icone-laranja', 'clock-history', 'Última resposta', $ultima ? formatar_data($ultima) : '—'],
];

$icone = 'bar-chart';
$titulo = $formulario['titulo'];
$subtitulo = 'Respostas do formulário';
$acoes = '<a href="' . url('formulario/exportar/' . $formulario['id']) . '" class="btn btn-success"><i class="bi bi-download" aria-hidden="true"></i> Baixar CSV</a>'
    . '<a href="' . url('formulario/index') . '" class="btn btn-outline-secondary"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>';
require __DIR__ . '/../partials/cabecalho.php';
?>
<div class="row g-3 mb-4">
    <?php foreach ($cards as [$cor, $iconeCard, $rotulo, $numero]): ?>
        <div class="col-12 col-sm-4">
            <div class="card card-via sem-hover h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="icone-redondo <?= $cor ?>"><i class="bi bi-<?= $iconeCard ?>" aria-hidden="true"></i></span>
                    <div>
                        <p class="fs-4 fw-bold mb-0"><?= e($numero) ?></p>
                        <p class="small text-secondary mb-0"><?= e($rotulo) ?></p>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if ($respostas && $resumo): ?>
    <div class="row g-3 mb-4">
        <?php foreach ($resumo as $campo): ?>
            <div class="col-md-6">
                <div class="card card-via sem-hover h-100 revelar">
                    <div class="card-body">
                        <h2 class="h6 text-break"><i class="bi bi-pie-chart text-success" aria-hidden="true"></i> <?= e($campo['rotulo']) ?></h2>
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
    <div class="card-via sem-hover estado-vazio">
        <i class="bi bi-chat-dots" aria-hidden="true"></i>
        <p>Ninguém respondeu este formulário ainda.</p>
        <a href="<?= url('formulario/responder/' . $formulario['id']) ?>" class="btn btn-success"><i class="bi bi-pencil-square" aria-hidden="true"></i> Abrir formulário</a>
    </div>
<?php else: ?>
    <div class="card-via sem-hover tabela-via">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Data</th>
                    <?php foreach ($campos as $c): ?>
                        <th><i class="bi bi-<?= icone_campo($c['tipo']) ?>" aria-hidden="true"></i> <?= e($c['rotulo']) ?></th>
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
