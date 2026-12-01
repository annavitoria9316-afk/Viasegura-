<?php
// Barra de progresso da média: a nota vai de 0 a 10, a barra de 0 a 100%
$barra = function (?string $media): string {
    if ($media === null) {
        return '<span class="text-secondary">—</span>';
    }
    $nota = (float) $media;
    $texto = number_format($nota, 1, ',', '.');
    $cor = $nota >= 7 ? 'success' : 'danger';

    return '<div class="d-flex align-items-center gap-2">'
        . '<div class="progress flex-grow-1" role="progressbar" aria-label="Nota média ' . $texto . '">'
        . '<div class="progress-bar bg-' . $cor . '" style="width: ' . round($nota * 10) . '%"></div></div>'
        . '<strong>' . $texto . '</strong></div>';
};
?>
<h1 class="h3 mb-4">Desempenho dos alunos</h1>

<h2 class="h5">Por aluno</h2>
<?php if (!$alunos): ?>
    <p class="text-secondary mb-4">Nenhum aluno cadastrado ainda.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Aluno</th>
                    <th class="text-center">Simulados</th>
                    <th class="w-50">Nota média</th>
                    <th class="text-center">Aprovação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alunos as $a): ?>
                    <tr>
                        <td><?= e($a['nome']) ?></td>
                        <td class="text-center"><?= (int) $a['quantidade'] ?></td>
                        <td><?= $barra($a['media']) ?></td>
                        <td class="text-center"><?= $a['aprovacao'] === null ? '—' : round((float) $a['aprovacao']) . '%' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="small text-secondary mb-4">Aprovação: simulados com nota igual ou maior que 7.</p>
<?php endif; ?>

<h2 class="h5">Por tema</h2>
<?php if (!$temas): ?>
    <p class="text-secondary">Nenhum simulado feito pelos alunos ainda.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Tema</th>
                    <th class="text-center">Simulados</th>
                    <th class="w-50">Nota média</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($temas as $t): ?>
                    <tr>
                        <td><?= e($t['tema']) ?></td>
                        <td class="text-center"><?= (int) $t['quantidade'] ?></td>
                        <td><?= $barra($t['media']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
