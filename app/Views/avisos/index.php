<?php
use App\Validators\AvisoValidator;

// Cor do badge de cada situação
$cores = ['ativo' => 'success', 'agendado' => 'info', 'expirado' => 'warning', 'desativado' => 'secondary'];
?>
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Avisos</h1>
    <a href="<?= url('aviso/create') ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Novo aviso</a>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Título</th>
                <th class="d-none d-md-table-cell">Público</th>
                <th class="d-none d-md-table-cell">Período</th>
                <th>Situação</th>
                <th class="text-end">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$lista): ?>
                <tr><td colspan="5" class="text-center text-secondary py-4">Nenhum aviso cadastrado.</td></tr>
            <?php endif; ?>
            <?php foreach ($lista as $a): ?>
                <tr>
                    <td class="fw-semibold text-break"><?= e($a['titulo']) ?></td>
                    <td class="d-none d-md-table-cell"><?= e(AvisoValidator::PUBLICOS[$a['publico']]) ?></td>
                    <td class="text-secondary d-none d-md-table-cell">
                        <?php if ($a['inicio'] === null && $a['fim'] === null): ?>
                            Sempre
                        <?php else: ?>
                            <?= $a['inicio'] ? 'de ' . formatar_data($a['inicio']) : '' ?>
                            <?= $a['fim'] ? 'até ' . formatar_data($a['fim']) : '' ?>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge text-bg-<?= $cores[$a['situacao']] ?>"><?= e($a['situacao']) ?></span></td>
                    <td class="text-end text-nowrap">
                        <form method="post" action="<?= url('aviso/alternar/' . $a['id']) ?>" class="d-inline"><?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary" title="<?= $a['ativo'] ? 'Desativar' : 'Ativar' ?>"><i class="bi bi-<?= $a['ativo'] ? 'toggle-on' : 'toggle-off' ?>"></i></button></form>
                        <a href="<?= url('aviso/edit/' . $a['id']) ?>" class="btn btn-sm btn-outline-success" title="Editar"><i class="bi bi-pencil"></i></a>
                        <form method="post" action="<?= url('aviso/delete/' . $a['id']) ?>" class="d-inline" onsubmit="return confirm('Confirma a exclusão?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" title="Excluir"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
