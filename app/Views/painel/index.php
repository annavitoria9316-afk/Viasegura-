<?php
// Sem simulados a média vem NULL do banco
$media = $totais['media'] === null ? '—' : number_format((float) $totais['media'], 1, ',', '.');

// Cards: [ícone, título, número, detalhe]
$cards = [
    ['people', 'Usuários', $totais['alunos'] + $totais['instrutores'], "{$totais['alunos']} aluno(s) e {$totais['instrutores']} instrutor(es)"],
    ['journal-text', 'Conteúdos', $totais['publicados'] + $totais['rascunhos'], "{$totais['publicados']} publicado(s) e {$totais['rascunhos']} rascunho(s)"],
    ['signpost-split', 'Trilhas', $totais['trilhas'], 'publicada(s) para os alunos'],
    ['patch-question', 'Questões', $totais['questoes'], 'no banco de questões'],
    ['pencil-square', 'Simulados feitos', $totais['simulados'], "Nota média geral: $media"],
];
?>
<h1 class="h3 mb-4">Painel do instrutor</h1>

<div class="row g-3 mb-4">
    <?php foreach ($cards as [$icone, $titulo, $numero, $detalhe]): ?>
        <div class="col-6 col-md-4 col-xl">
            <div class="card h-100">
                <div class="card-body">
                    <i class="bi bi-<?= $icone ?> fs-2 text-success"></i>
                    <h2 class="h6 text-secondary mt-2 mb-1"><?= e($titulo) ?></h2>
                    <p class="fs-2 fw-bold mb-0"><?= (int) $numero ?></p>
                    <p class="small text-secondary mb-0"><?= e($detalhe) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<h2 class="h5">Últimos simulados</h2>
<?php if (!$simulados): ?>
    <p class="text-secondary">Nenhum simulado feito ainda.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Aluno</th>
                    <th>Tema</th>
                    <th>Nota</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($simulados as $s): ?>
                    <tr>
                        <td><?= e($s['aluno']) ?></td>
                        <td><?= e($s['tema'] ?? 'Todos os temas') ?></td>
                        <td>
                            <span class="badge text-bg-<?= $s['nota'] >= 7 ? 'success' : 'danger' ?>">
                                <?= number_format((float) $s['nota'], 1, ',', '.') ?>
                            </span>
                        </td>
                        <td class="text-nowrap"><?= formatar_data($s['feito_em'], true) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
