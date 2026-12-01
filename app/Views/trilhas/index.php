<?php
$icone = 'signpost-split';
$titulo = 'Trilhas de aulas';
$subtitulo = 'Monte sequências de aulas para os alunos.';
$acoes = '<a href="' . url('trilha/create') . '" class="btn btn-success"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nova trilha</a>';
require __DIR__ . '/../partials/cabecalho.php';
?>

<div class="card-via sem-hover tabela-via">
    <?php if (!$trilhas): ?>
        <div class="estado-vazio">
            <i class="bi bi-signpost-split" aria-hidden="true"></i>
            <p>Nenhuma trilha cadastrada. Que tal criar a primeira?</p>
            <a href="<?= url('trilha/create') ?>" class="btn btn-success"><i class="bi bi-plus-lg" aria-hidden="true"></i> Criar trilha</a>
        </div>
    <?php else: ?>
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Título</th>
                    <th class="d-none d-md-table-cell">Tema</th>
                    <th class="text-center d-none d-md-table-cell">Aulas</th>
                    <th class="d-none d-sm-table-cell">Situação</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($trilhas as $t):
                    $aulas = (int) $t['total_aulas'];
                    $situacao = $t['publicada'] ? 'Publicada' : 'Rascunho';
                ?>
                    <tr>
                        <td class="fw-semibold text-break">
                            <?= e($t['titulo']) ?>
                            <span class="d-block d-md-none small text-secondary"><?= $aulas ?> <?= $aulas === 1 ? 'aula' : 'aulas' ?><span class="d-sm-none"> · <?= $situacao ?></span></span>
                        </td>
                        <td class="d-none d-md-table-cell">
                            <?php if ($t['tema_nome'] !== null): ?>
                                <span class="badge badge-tema"><i class="bi bi-<?= icone_tema($t['tema_nome']) ?>" aria-hidden="true"></i> <?= e($t['tema_nome']) ?></span>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                        <td class="text-center d-none d-md-table-cell"><?= $aulas ?></td>
                        <td class="d-none d-sm-table-cell"><span class="badge text-bg-<?= $t['publicada'] ? 'success' : 'secondary' ?>"><i class="bi bi-<?= $t['publicada'] ? 'eye' : 'eye-slash' ?>" aria-hidden="true"></i> <?= $situacao ?></span></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('trilha/aulas/' . $t['id']) ?>" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Aulas" aria-label="Aulas da trilha <?= e($t['titulo']) ?>"><i class="bi bi-list-ol" aria-hidden="true"></i></a>
                            <a href="<?= url('trilha/edit/' . $t['id']) ?>" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" title="Editar" aria-label="Editar <?= e($t['titulo']) ?>"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                            <form method="post" action="<?= url('trilha/delete/' . $t['id']) ?>" class="d-inline" data-confirm="Excluir a trilha “<?= e($t['titulo']) ?>”? O progresso dos alunos nela será perdido."><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Excluir" aria-label="Excluir <?= e($t['titulo']) ?>"><i class="bi bi-trash" aria-hidden="true"></i></button></form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
