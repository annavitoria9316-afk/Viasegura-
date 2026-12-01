<?php
$icone = 'ui-checks';
$titulo = 'Formulários';
$subtitulo = 'Pesquisas e questionários para os alunos.';
$acoes = '<a href="' . url('formulario/create') . '" class="btn btn-success"><i class="bi bi-plus-lg" aria-hidden="true"></i> Novo formulário</a>';
require __DIR__ . '/../partials/cabecalho.php';
?>

<div class="card-via sem-hover tabela-via">
    <?php if (!$formularios): ?>
        <div class="estado-vazio">
            <i class="bi bi-ui-checks" aria-hidden="true"></i>
            <p>Nenhum formulário ainda. Monte o primeiro!</p>
            <a href="<?= url('formulario/create') ?>" class="btn btn-success"><i class="bi bi-plus-lg" aria-hidden="true"></i> Montar formulário</a>
        </div>
    <?php else: ?>
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Título</th>
                    <th class="text-center d-none d-md-table-cell">Campos</th>
                    <th class="text-center d-none d-md-table-cell">Respostas</th>
                    <th>Situação</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($formularios as $f): ?>
                    <tr>
                        <td class="fw-semibold text-break"><?= e($f['titulo']) ?></td>
                        <td class="text-center d-none d-md-table-cell"><span class="badge badge-tema"><i class="bi bi-list-check" aria-hidden="true"></i> <?= (int) $f['total_campos'] ?></span></td>
                        <td class="text-center d-none d-md-table-cell"><span class="badge text-bg-warning"><i class="bi bi-chat-dots" aria-hidden="true"></i> <?= (int) $f['total_respostas'] ?></span></td>
                        <td><span class="badge text-bg-<?= $f['ativo'] ? 'success' : 'secondary' ?>"><i class="bi bi-<?= $f['ativo'] ? 'check-circle' : 'pause-circle' ?>" aria-hidden="true"></i> <?= $f['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('formulario/respostas/' . $f['id']) ?>" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Respostas" aria-label="Respostas de <?= e($f['titulo']) ?>"><i class="bi bi-bar-chart"></i></a>
                            <a href="<?= url('formulario/edit/' . $f['id']) ?>" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" title="Editar" aria-label="Editar <?= e($f['titulo']) ?>"><i class="bi bi-pencil"></i></a>
                            <form method="post" action="<?= url('formulario/delete/' . $f['id']) ?>" class="d-inline" data-confirm="Excluir o formulário <?= e($f['titulo']) ?>? As respostas também serão apagadas."><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Excluir" aria-label="Excluir <?= e($f['titulo']) ?>"><i class="bi bi-trash"></i></button></form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
