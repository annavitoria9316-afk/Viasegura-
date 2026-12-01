<?php
$icone = 'patch-question';
$titulo = 'Questões';
$subtitulo = 'O banco de questões dos simulados.';
$acoes = '<a href="' . url('questao/create') . '" class="btn btn-success"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nova questão</a>';
require __DIR__ . '/../partials/cabecalho.php';
?>

<form method="get" action="<?= url('questao/index') ?>" class="row g-2 mb-4">
    <div class="col-md-6">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-tags" aria-hidden="true"></i></span>
            <select name="tema" class="form-select" aria-label="Tema">
                <option value="">Todos os temas</option>
                <?php foreach ($temas as $t): ?>
                    <option value="<?= (int) $t['id'] ?>" data-icone="<?= icone_tema($t['nome']) ?>" <?= (int) $t['id'] === $temaId ? 'selected' : '' ?>><?= e($t['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <button class="btn btn-outline-success"><i class="bi bi-funnel" aria-hidden="true"></i> Filtrar</button>
        <a href="<?= url('questao/index') ?>" class="btn btn-outline-secondary">Limpar</a>
    </div>
</form>

<div class="card-via sem-hover tabela-via">
    <?php if (!$questoes): ?>
        <div class="estado-vazio">
            <i class="bi bi-patch-question" aria-hidden="true"></i>
            <p>Nenhuma questão encontrada. Que tal cadastrar uma?</p>
            <a href="<?= url('questao/create') ?>" class="btn btn-success"><i class="bi bi-plus-lg" aria-hidden="true"></i> Cadastrar questão</a>
        </div>
    <?php else: ?>
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Enunciado</th>
                    <th class="d-none d-md-table-cell">Tema</th>
                    <th class="text-center">Correta</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($questoes as $q): ?>
                    <tr>
                        <td>
                            <?= e(mb_strimwidth($q['enunciado'], 0, 90, '...')) ?>
                            <span class="d-block d-md-none small text-secondary"><i class="bi bi-<?= icone_tema($q['tema']) ?>" aria-hidden="true"></i> <?= e($q['tema']) ?></span>
                        </td>
                        <td class="text-nowrap d-none d-md-table-cell"><span class="badge badge-tema"><i class="bi bi-<?= icone_tema($q['tema']) ?>" aria-hidden="true"></i> <?= e($q['tema']) ?></span></td>
                        <td class="text-center"><span class="letra-circulo"><?= e($q['correta']) ?></span></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('questao/edit/' . $q['id']) ?>" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" title="Editar" aria-label="Editar questão <?= (int) $q['id'] ?>"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                            <form method="post" action="<?= url('questao/delete/' . $q['id']) ?>" class="d-inline" data-confirm="Excluir esta questão do banco?"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Excluir" aria-label="Excluir questão <?= (int) $q['id'] ?>"><i class="bi bi-trash" aria-hidden="true"></i></button></form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
