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
            </tr>
        </thead>
        <tbody>
            <?php if (!$formularios): ?>
                <tr><td colspan="4" class="text-center text-secondary py-4">Nenhum formulário cadastrado.</td></tr>
            <?php endif; ?>
            <?php foreach ($formularios as $f): ?>
                <tr>
                    <td class="fw-semibold text-break"><?= e($f['titulo']) ?></td>
                    <td class="text-center"><?= (int) $f['total_campos'] ?></td>
                    <td class="text-center"><?= (int) $f['total_respostas'] ?></td>
                    <td><span class="badge text-bg-<?= $f['ativo'] ? 'success' : 'secondary' ?>"><?= $f['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
