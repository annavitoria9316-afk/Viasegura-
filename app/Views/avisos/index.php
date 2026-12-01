<?php
use App\Validators\AvisoValidator;

// Cor do badge de cada situação
$cores = ['ativo' => 'success', 'agendado' => 'info', 'expirado' => 'warning', 'desativado' => 'secondary'];
$icones = ['ativo' => 'check-circle', 'agendado' => 'clock', 'expirado' => 'hourglass-bottom', 'desativado' => 'pause-circle'];

$icone = 'megaphone';
$titulo = 'Avisos';
$subtitulo = 'Comunicados que aparecem no topo das páginas.';
$acoes = '<a href="' . url('aviso/create') . '" class="btn btn-success"><i class="bi bi-plus-lg" aria-hidden="true"></i> Novo aviso</a>';
require __DIR__ . '/../partials/cabecalho.php';
?>

<div class="card-via sem-hover tabela-via">
    <?php if (!$lista): ?>
        <div class="estado-vazio">
            <i class="bi bi-megaphone" aria-hidden="true"></i>
            <p>Nenhum aviso ainda. Publique o primeiro comunicado!</p>
            <a href="<?= url('aviso/create') ?>" class="btn btn-success"><i class="bi bi-plus-lg" aria-hidden="true"></i> Criar aviso</a>
        </div>
    <?php else: ?>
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
                <?php foreach ($lista as $a): ?>
                    <tr>
                        <td class="fw-semibold text-break"><i class="bi bi-<?= icone_aviso($a['tipo']) ?> text-<?= e($a['tipo']) ?>" aria-hidden="true"></i> <?= e($a['titulo']) ?></td>
                        <td class="d-none d-md-table-cell"><i class="bi bi-people" aria-hidden="true"></i> <?= e(AvisoValidator::PUBLICOS[$a['publico']]) ?></td>
                        <td class="text-secondary d-none d-md-table-cell">
                            <?php if ($a['inicio'] === null && $a['fim'] === null): ?>
                                Sempre
                            <?php else: ?>
                                <?= $a['inicio'] ? 'de ' . formatar_data($a['inicio']) : '' ?>
                                <?= $a['fim'] ? 'até ' . formatar_data($a['fim']) : '' ?>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge text-bg-<?= $cores[$a['situacao']] ?>"><i class="bi bi-<?= $icones[$a['situacao']] ?>" aria-hidden="true"></i> <?= e($a['situacao']) ?></span></td>
                        <td class="text-end text-nowrap">
                            <form method="post" action="<?= url('aviso/alternar/' . $a['id']) ?>" class="d-inline"><?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="<?= $a['ativo'] ? 'Desativar' : 'Ativar' ?>" aria-label="<?= $a['ativo'] ? 'Desativar' : 'Ativar' ?> <?= e($a['titulo']) ?>"><i class="bi bi-<?= $a['ativo'] ? 'toggle-on' : 'toggle-off' ?>"></i></button></form>
                            <a href="<?= url('aviso/edit/' . $a['id']) ?>" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" title="Editar" aria-label="Editar <?= e($a['titulo']) ?>"><i class="bi bi-pencil"></i></a>
                            <form method="post" action="<?= url('aviso/delete/' . $a['id']) ?>" class="d-inline" data-confirm="Excluir o aviso <?= e($a['titulo']) ?>?"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Excluir" aria-label="Excluir <?= e($a['titulo']) ?>"><i class="bi bi-trash"></i></button></form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
