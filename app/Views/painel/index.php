<?php
// Sem simulados a média vem NULL do banco
$media = $totais['media'] === null ? '—' : number_format((float) $totais['media'], 1, ',', '.');

// Cards: [cor, ícone, título, número, detalhe]
$cards = [
    ['', 'people', 'Usuários', $totais['alunos'] + $totais['instrutores'], "{$totais['alunos']} aluno(s) e {$totais['instrutores']} instrutor(es)"],
    ['icone-azul', 'journal-text', 'Conteúdos', $totais['publicados'] + $totais['rascunhos'], "{$totais['publicados']} publicado(s) e {$totais['rascunhos']} rascunho(s)"],
    ['icone-laranja', 'signpost-split', 'Trilhas', $totais['trilhas'], 'publicada(s) para os alunos'],
    ['icone-roxo', 'patch-question', 'Questões', $totais['questoes'], 'no banco de questões'],
    ['icone-perigo', 'pencil-square', 'Simulados feitos', $totais['simulados'], "Nota média geral: $media"],
];

$icone = 'speedometer2';
$titulo = 'Painel do instrutor';
$subtitulo = 'Visão geral do sistema.';
$acoes = '<a href="' . url('painel/desempenho') . '" class="btn btn-outline-success"><i class="bi bi-bar-chart" aria-hidden="true"></i> Desempenho</a>';
require __DIR__ . '/../partials/cabecalho.php';
?>

<div class="row g-3 mb-4">
    <?php foreach ($cards as [$cor, $icone, $titulo, $numero, $detalhe]): ?>
        <div class="col-6 col-md-4 col-xl">
            <div class="card card-via sem-hover h-100">
                <div class="card-body">
                    <span class="icone-redondo <?= $cor ?>"><i class="bi bi-<?= $icone ?>" aria-hidden="true"></i></span>
                    <h2 class="h6 text-secondary mt-2 mb-1"><?= e($titulo) ?></h2>
                    <p class="numero-destaque mb-0"><?= (int) $numero ?></p>
                    <p class="small text-secondary mb-0"><?= e($detalhe) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<h2 class="h5 mb-3"><i class="bi bi-clock-history" aria-hidden="true"></i> Últimos simulados</h2>
<?php if (!$simulados): ?>
    <div class="card-via sem-hover estado-vazio">
        <i class="bi bi-pencil-square" aria-hidden="true"></i>
        <p>Nenhum simulado feito ainda. Que tal conferir o banco de questões?</p>
        <a href="<?= url('questao/index') ?>" class="btn btn-success"><i class="bi bi-patch-question" aria-hidden="true"></i> Ver questões</a>
    </div>
<?php else: ?>
    <div class="card-via sem-hover tabela-via">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Aluno</th>
                    <th>Tema</th>
                    <th>Nota</th>
                    <th class="d-none d-sm-table-cell">Data</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($simulados as $s): ?>
                    <tr>
                        <td><?= e($s['aluno']) ?></td>
                        <td><span class="badge badge-tema"><i class="bi bi-<?= $s['tema'] === null ? 'collection' : icone_tema($s['tema']) ?>" aria-hidden="true"></i> <?= e($s['tema'] ?? 'Todos os temas') ?></span></td>
                        <td>
                            <span class="badge text-bg-<?= cor_nota((float) $s['nota']) ?>">
                                <?= number_format((float) $s['nota'], 1, ',', '.') ?>
                            </span>
                        </td>
                        <td class="text-nowrap d-none d-sm-table-cell"><?= formatar_data($s['feito_em'], true) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
