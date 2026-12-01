<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Meu histórico</h1>
    <a href="<?= url('simulado/novo') ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Novo simulado</a>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Data</th>
                <th>Tema</th>
                <th>Acertos</th>
                <th>Nota</th>
                <th>Situação</th>
                <th class="text-end">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$simulados): ?>
                <tr><td colspan="6" class="text-center text-secondary py-4">Você ainda não fez nenhum simulado.</td></tr>
            <?php endif; ?>
            <?php foreach ($simulados as $s): ?>
                <tr>
                    <td class="text-nowrap"><?= formatar_data($s['feito_em'], true) ?></td>
                    <td><?= e($s['tema'] ?? 'Todos os temas') ?></td>
                    <td><?= (int) $s['acertos'] ?> de <?= (int) $s['total_questoes'] ?></td>
                    <td><?= number_format((float) $s['nota'], 2, ',', '') ?></td>
                    <td><span class="badge text-bg-<?= $s['aprovado'] ? 'success' : 'danger' ?>"><?= $s['aprovado'] ? 'Aprovado' : 'Reprovado' ?></span></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= url('simulado/resultado/' . $s['id']) ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-eye"></i> Ver</a>
                        <form method="post" action="<?= url('simulado/delete/' . $s['id']) ?>" class="d-inline" onsubmit="return confirm('Confirma a exclusão?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Excluir</button></form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
