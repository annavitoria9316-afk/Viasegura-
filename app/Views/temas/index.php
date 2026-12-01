<?php
$icone = 'tags';
$titulo = 'Temas';
$subtitulo = 'Os assuntos que organizam conteúdos e questões.';
$acoes = '<a href="' . url('tema/create') . '" class="btn btn-success"><i class="bi bi-plus-lg" aria-hidden="true"></i> Novo tema</a>';
require __DIR__ . '/../partials/cabecalho.php';
?>

<div class="card-via sem-hover tabela-via">
    <?php if (!$temas): ?>
        <div class="estado-vazio">
            <i class="bi bi-tags" aria-hidden="true"></i>
            <p>Nenhum tema ainda. Crie o primeiro para organizar as aulas!</p>
            <a href="<?= url('tema/create') ?>" class="btn btn-success"><i class="bi bi-plus-lg" aria-hidden="true"></i> Criar tema</a>
        </div>
    <?php else: ?>
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th class="d-none d-md-table-cell">Descrição</th>
                    <th class="text-center d-none d-sm-table-cell">Conteúdos</th>
                    <th class="text-center d-none d-sm-table-cell">Questões</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($temas as $t): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="icone-redondo icone-pequeno"><i class="bi bi-<?= icone_tema($t['nome']) ?>" aria-hidden="true"></i></span>
                                <span class="cabecalho-texto">
                                    <span class="fw-semibold text-break"><?= e($t['nome']) ?></span>
                                    <span class="d-block d-sm-none small text-secondary"><?= (int) $t['total_conteudos'] ?> conteúdos · <?= (int) $t['total_questoes'] ?> questões</span>
                                </span>
                            </div>
                        </td>
                        <td class="text-secondary d-none d-md-table-cell"><?= e($t['descricao']) ?></td>
                        <td class="text-center d-none d-sm-table-cell"><span class="badge text-bg-success"><i class="bi bi-journal-text" aria-hidden="true"></i> <?= (int) $t['total_conteudos'] ?></span></td>
                        <td class="text-center d-none d-sm-table-cell"><span class="badge text-bg-warning"><i class="bi bi-patch-question" aria-hidden="true"></i> <?= (int) $t['total_questoes'] ?></span></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('tema/edit/' . $t['id']) ?>" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" title="Editar" aria-label="Editar <?= e($t['nome']) ?>"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                            <form method="post" action="<?= url('tema/delete/' . $t['id']) ?>" class="d-inline" data-confirm="Excluir o tema <?= e($t['nome']) ?>?"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Excluir" aria-label="Excluir <?= e($t['nome']) ?>"><i class="bi bi-trash" aria-hidden="true"></i></button></form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
