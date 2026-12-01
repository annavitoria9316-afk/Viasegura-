<?php
$icone = 'people';
$titulo = 'Usuários';
$subtitulo = 'Alunos e instrutores cadastrados no sistema.';
$acoes = '<a href="' . url('usuario/create') . '" class="btn btn-success"><i class="bi bi-person-plus" aria-hidden="true"></i> Novo usuário</a>';
require __DIR__ . '/../partials/cabecalho.php';
?>

<form method="get" action="<?= url('usuario/index') ?>" class="row g-2 mb-4">
    <div class="col-md-6">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
            <input type="search" name="q" class="form-control" placeholder="Nome, e-mail ou CPF" aria-label="Pesquisar" value="<?= e($q) ?>">
        </div>
    </div>
    <div class="col-md-3">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
            <select name="perfil" class="form-select" aria-label="Perfil">
                <option value="">Todos os perfis</option>
                <option value="aluno" <?= $perfil === 'aluno' ? 'selected' : '' ?>>Aluno</option>
                <option value="instrutor" <?= $perfil === 'instrutor' ? 'selected' : '' ?>>Instrutor</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <button class="btn btn-outline-success"><i class="bi bi-search" aria-hidden="true"></i> Pesquisar</button>
        <a href="<?= url('usuario/index') ?>" class="btn btn-outline-secondary">Limpar</a>
    </div>
</form>

<div class="card-via sem-hover tabela-via">
    <?php if (!$usuarios): ?>
        <div class="estado-vazio">
            <i class="bi bi-person-x" aria-hidden="true"></i>
            <p>Ninguém por aqui com essa busca. Que tal limpar os filtros?</p>
            <a href="<?= url('usuario/index') ?>" class="btn btn-success"><i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i> Ver todos</a>
        </div>
    <?php else: ?>
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th class="d-none d-lg-table-cell">E-mail</th>
                    <th class="d-none d-lg-table-cell">CPF</th>
                    <th class="d-none d-lg-table-cell">Nascimento</th>
                    <th>Perfil</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): $nomeCompleto = $u['nome'] . ' ' . $u['sobrenome']; $ehInstrutor = $u['perfil'] === 'instrutor'; ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar d-none d-sm-inline-flex" aria-hidden="true"><?= e(iniciais($nomeCompleto)) ?></span>
                                <div class="cabecalho-texto">
                                    <span class="fw-semibold"><?= e($nomeCompleto) ?></span>
                                    <span class="d-block d-lg-none small text-secondary text-break"><?= e($u['email']) ?></span>
                                    <span class="d-block d-lg-none small text-secondary">CPF <?= e(formatar_cpf($u['cpf'])) ?> · <?= formatar_data($u['data_nascimento']) ?></span>
                                </div>
                            </div>
                        </td>
                        <td class="d-none d-lg-table-cell"><?= e($u['email']) ?></td>
                        <td class="text-nowrap d-none d-lg-table-cell"><?= e(formatar_cpf($u['cpf'])) ?></td>
                        <td class="d-none d-lg-table-cell"><?= formatar_data($u['data_nascimento']) ?></td>
                        <td>
                            <span class="badge text-bg-<?= $ehInstrutor ? 'warning' : 'success' ?>">
                                <i class="bi bi-<?= $ehInstrutor ? 'person-video3' : 'mortarboard' ?>" aria-hidden="true"></i> <?= $ehInstrutor ? 'Instrutor' : 'Aluno' ?>
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('usuario/edit/' . $u['id']) ?>" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" title="Editar" aria-label="Editar <?= e($nomeCompleto) ?>"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                            <?php if ((int) $u['id'] !== usuario_logado()['id']): ?>
                                <form method="post" action="<?= url('usuario/delete/' . $u['id']) ?>" class="d-inline" data-confirm="Excluir <?= e($nomeCompleto) ?>? Os simulados dessa pessoa também serão apagados."><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Excluir" aria-label="Excluir <?= e($nomeCompleto) ?>"><i class="bi bi-trash" aria-hidden="true"></i></button></form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
