<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Questões</h1>
    <a href="<?= url('questao/create') ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Nova questão</a>
</div>

<form method="get" action="<?= url('questao/index') ?>" class="row g-2 mb-3">
    <div class="col-md-6">
        <select name="tema" class="form-select" aria-label="Tema">
            <option value="">Todos os temas</option>
            <?php foreach ($temas as $t): ?>
                <option value="<?= (int) $t['id'] ?>" <?= (int) $t['id'] === $temaId ? 'selected' : '' ?>><?= e($t['nome']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6">
        <button class="btn btn-outline-success"><i class="bi bi-funnel"></i> Filtrar</button>
        <a href="<?= url('questao/index') ?>" class="btn btn-outline-secondary">Limpar</a>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Enunciado</th>
                <th>Tema</th>
                <th class="text-center">Correta</th>
                <th class="text-end">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$questoes): ?>
                <tr><td colspan="4" class="text-center text-secondary py-4">Nenhuma questão encontrada.</td></tr>
            <?php endif; ?>
            <?php foreach ($questoes as $q): ?>
                <tr>
                    <td><?= e(mb_strimwidth($q['enunciado'], 0, 90, '...')) ?></td>
                    <td class="text-nowrap"><?= e($q['tema']) ?></td>
                    <td class="text-center"><span class="badge text-bg-success"><?= e($q['correta']) ?></span></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= url('questao/edit/' . $q['id']) ?>" class="btn btn-sm btn-outline-success" title="Editar"><i class="bi bi-pencil"></i></a>
                        <form method="post" action="<?= url('questao/delete/' . $q['id']) ?>" class="d-inline" onsubmit="return confirm('Confirma a exclusão?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
