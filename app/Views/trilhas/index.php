<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Trilhas de aulas</h1>
    <a href="<?= url('trilha/create') ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Nova trilha</a>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Título</th>
                <th class="d-none d-md-table-cell">Tema</th>
                <th class="text-center d-none d-sm-table-cell">Aulas</th>
                <th>Situação</th>
                <th class="text-end">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$trilhas): ?>
                <tr><td colspan="5" class="text-center text-secondary py-4">Nenhuma trilha cadastrada.</td></tr>
            <?php endif; ?>
            <?php foreach ($trilhas as $t): ?>
                <tr>
                    <td class="fw-semibold text-break"><?= e($t['titulo']) ?></td>
                    <td class="text-secondary d-none d-md-table-cell"><?= e($t['tema_nome'] ?? '—') ?></td>
                    <td class="text-center d-none d-sm-table-cell"><?= (int) $t['total_aulas'] ?></td>
                    <td><span class="badge text-bg-<?= $t['publicada'] ? 'success' : 'secondary' ?>"><?= $t['publicada'] ? 'Publicada' : 'Rascunho' ?></span></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= url('trilha/aulas/' . $t['id']) ?>" class="btn btn-sm btn-outline-secondary" title="Aulas"><i class="bi bi-list-ol"></i><span class="d-none d-md-inline"> Aulas</span></a>
                        <a href="<?= url('trilha/edit/' . $t['id']) ?>" class="btn btn-sm btn-outline-success" title="Editar"><i class="bi bi-pencil"></i></a>
                        <form method="post" action="<?= url('trilha/delete/' . $t['id']) ?>" class="d-inline" onsubmit="return confirm('Confirma a exclusão?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" title="Excluir"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
