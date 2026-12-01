<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Temas</h1>
    <a href="<?= url('tema/create') ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Novo tema</a>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Nome</th>
                <th class="d-none d-md-table-cell">Descrição</th>
                <th class="text-center">Conteúdos</th>
                <th class="text-center">Questões</th>
                <th class="text-end">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$temas): ?>
                <tr><td colspan="5" class="text-center text-secondary py-4">Nenhum tema cadastrado.</td></tr>
            <?php endif; ?>
            <?php foreach ($temas as $t): ?>
                <tr>
                    <td class="fw-semibold"><?= e($t['nome']) ?></td>
                    <td class="text-secondary d-none d-md-table-cell"><?= e($t['descricao']) ?></td>
                    <td class="text-center"><?= (int) $t['total_conteudos'] ?></td>
                    <td class="text-center"><?= (int) $t['total_questoes'] ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= url('tema/edit/' . $t['id']) ?>" class="btn btn-sm btn-outline-success" title="Editar"><i class="bi bi-pencil"></i></a>
                        <form method="post" action="<?= url('tema/delete/' . $t['id']) ?>" class="d-inline" onsubmit="return confirm('Confirma a exclusão?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
