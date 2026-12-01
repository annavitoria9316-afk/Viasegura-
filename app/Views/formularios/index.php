<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Formulários</h1>
    <a href="<?= url('formulario/create') ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Novo formulário</a>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Título</th>
                <th class="text-center">Campos</th>
                <th class="text-center">Respostas</th>
                <th>Situação</th>
                <th class="text-end">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$formularios): ?>
                <tr><td colspan="5" class="text-center text-secondary py-4">Nenhum formulário cadastrado.</td></tr>
            <?php endif; ?>
            <?php foreach ($formularios as $f): ?>
                <tr>
                    <td class="fw-semibold text-break"><?= e($f['titulo']) ?></td>
                    <td class="text-center"><?= (int) $f['total_campos'] ?></td>
                    <td class="text-center"><?= (int) $f['total_respostas'] ?></td>
                    <td><span class="badge text-bg-<?= $f['ativo'] ? 'success' : 'secondary' ?>"><?= $f['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= url('formulario/respostas/' . $f['id']) ?>" class="btn btn-sm btn-outline-secondary" title="Respostas"><i class="bi bi-bar-chart"></i></a>
                        <a href="<?= url('formulario/edit/' . $f['id']) ?>" class="btn btn-sm btn-outline-success" title="Editar"><i class="bi bi-pencil"></i></a>
                        <form method="post" action="<?= url('formulario/delete/' . $f['id']) ?>" class="d-inline" onsubmit="return confirm('Confirma a exclusão?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
