<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Usuários</h1>
    <a href="<?= url('usuario/create') ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Novo usuário</a>
</div>

<form method="get" action="<?= url('usuario/index') ?>" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="search" name="q" class="form-control" placeholder="Nome, e-mail ou CPF" aria-label="Pesquisar" value="<?= e($q) ?>">
    </div>
    <div class="col-md-3">
        <select name="perfil" class="form-select" aria-label="Perfil">
            <option value="">Todos os perfis</option>
            <option value="aluno" <?= $perfil === 'aluno' ? 'selected' : '' ?>>Aluno</option>
            <option value="instrutor" <?= $perfil === 'instrutor' ? 'selected' : '' ?>>Instrutor</option>
        </select>
    </div>
    <div class="col-md-3">
        <button class="btn btn-outline-success"><i class="bi bi-search"></i> Pesquisar</button>
        <a href="<?= url('usuario/index') ?>" class="btn btn-outline-secondary">Limpar</a>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Nome</th>
                <th>E-mail</th>
                <th>CPF</th>
                <th>Nascimento</th>
                <th>Perfil</th>
                <th class="text-end">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$usuarios): ?>
                <tr><td colspan="6" class="text-center text-secondary py-4">Nenhum usuário encontrado.</td></tr>
            <?php endif; ?>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= e($u['nome'] . ' ' . $u['sobrenome']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td class="text-nowrap"><?= e(formatar_cpf($u['cpf'])) ?></td>
                    <td><?= formatar_data($u['data_nascimento']) ?></td>
                    <td>
                        <span class="badge text-bg-<?= $u['perfil'] === 'instrutor' ? 'warning' : 'success' ?>">
                            <?= $u['perfil'] === 'instrutor' ? 'Instrutor' : 'Aluno' ?>
                        </span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="<?= url('usuario/edit/' . $u['id']) ?>" class="btn btn-sm btn-outline-success" title="Editar"><i class="bi bi-pencil"></i></a>
                        <?php if ((int) $u['id'] !== usuario_logado()['id']): ?>
                            <form method="post" action="<?= url('usuario/delete/' . $u['id']) ?>" class="d-inline" onsubmit="return confirm('Confirma a exclusão?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
