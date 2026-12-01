<?php
// Barra de progresso da média: a nota vai de 0 a 10, a barra de 0 a 100%
$barra = function (?string $media): string {
    if ($media === null) {
        return '<span class="text-secondary">—</span>';
    }
    $nota = (float) $media;
    $texto = number_format($nota, 1, ',', '.');
    $cor = cor_nota($nota);

    return '<div class="d-flex align-items-center gap-2">'
        . '<div class="progress flex-grow-1" role="progressbar" aria-label="Nota média ' . $texto . '" aria-valuenow="' . round($nota * 10) . '" aria-valuemin="0" aria-valuemax="100">'
        . '<div class="progress-bar bg-' . $cor . '" style="width: ' . round($nota * 10) . '%"></div></div>'
        . '<strong>' . $texto . '</strong></div>';
};

// Números do topo, calculados a partir da lista de alunos
$comNota = array_filter($alunos, fn (array $a): bool => $a['media'] !== null);
$feitos = array_sum(array_map(fn (array $a): int => (int) $a['quantidade'], $alunos));
$soma = array_sum(array_map(fn (array $a): float => (float) $a['media'] * (int) $a['quantidade'], $comNota));
$geral = $feitos > 0 ? $soma / $feitos : null;
$corGeral = ['success' => '', 'warning' => 'icone-laranja', 'danger' => 'icone-perigo'][cor_nota($geral ?? 10)];
$cards = [
    ['', 'mortarboard', 'Alunos', (string) count($alunos)],
    ['icone-azul', 'pencil-square', 'Simulados dos alunos', (string) $feitos],
    [$corGeral, 'award', 'Nota média geral', $geral === null ? '—' : number_format($geral, 1, ',', '.')],
];

$icone = 'bar-chart';
$titulo = 'Desempenho dos alunos';
$subtitulo = 'Notas médias por aluno e por tema.';
require __DIR__ . '/../partials/cabecalho.php';
?>
<div class="row g-3 mb-4">
    <?php foreach ($cards as [$cor, $iconeCard, $rotulo, $numero]): ?>
        <div class="col-12 col-sm-4">
            <div class="card card-via sem-hover h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="icone-redondo <?= $cor ?>"><i class="bi bi-<?= $iconeCard ?>" aria-hidden="true"></i></span>
                    <div>
                        <p class="numero-destaque mb-0"><?= e($numero) ?></p>
                        <p class="small text-secondary mb-0"><?= e($rotulo) ?></p>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<h2 class="h5 mb-3"><i class="bi bi-people" aria-hidden="true"></i> Por aluno</h2>
<?php if (!$alunos): ?>
    <div class="card-via sem-hover estado-vazio mb-4">
        <i class="bi bi-mortarboard" aria-hidden="true"></i>
        <p>Nenhum aluno cadastrado ainda.</p>
        <a href="<?= url('usuario/create') ?>" class="btn btn-success"><i class="bi bi-person-plus" aria-hidden="true"></i> Cadastrar aluno</a>
    </div>
<?php else: ?>
    <div class="card-via sem-hover tabela-via mb-3">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Aluno</th>
                    <th class="text-center d-none d-sm-table-cell">Simulados</th>
                    <th class="coluna-barra">Nota média</th>
                    <th class="text-center">Aprovação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alunos as $a): ?>
                    <tr>
                        <td><?= e($a['nome']) ?></td>
                        <td class="text-center d-none d-sm-table-cell"><?= (int) $a['quantidade'] ?></td>
                        <td><?= $barra($a['media']) ?></td>
                        <td class="text-center"><?= $a['aprovacao'] === null ? '—' : round((float) $a['aprovacao']) . '%' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="small text-secondary mb-4">Aprovação: simulados com nota igual ou maior que 7. Barra vermelha: abaixo de 5; amarela: de 5 a 7; verde: 7 ou mais.</p>
<?php endif; ?>

<h2 class="h5 mb-3"><i class="bi bi-tags" aria-hidden="true"></i> Por tema</h2>
<?php if (!$temas): ?>
    <div class="card-via sem-hover estado-vazio">
        <i class="bi bi-pencil-square" aria-hidden="true"></i>
        <p>Nenhum simulado feito pelos alunos ainda.</p>
        <a href="<?= url('questao/index') ?>" class="btn btn-success"><i class="bi bi-patch-question" aria-hidden="true"></i> Ver questões</a>
    </div>
<?php else: ?>
    <div class="card-via sem-hover tabela-via mb-3">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Tema</th>
                    <th class="text-center d-none d-sm-table-cell">Simulados</th>
                    <th class="coluna-barra">Nota média</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($temas as $t): ?>
                    <tr>
                        <td><span class="badge badge-tema"><i class="bi bi-<?= icone_tema($t['tema']) ?>" aria-hidden="true"></i> <?= e($t['tema']) ?></span></td>
                        <td class="text-center d-none d-sm-table-cell"><?= (int) $t['quantidade'] ?></td>
                        <td><?= $barra($t['media']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
