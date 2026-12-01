<?php
use App\Validators\ConteudoValidator;

$tipos = ConteudoValidator::TIPOS;
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Conteúdos</h1>
    <?php if (is_instrutor()): ?>
        <a href="<?= url('conteudo/create') ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Novo conteúdo</a>
    <?php endif; ?>
</div>

<form method="get" action="<?= url('conteudo/index') ?>" class="row g-2 mb-4">
    <div class="col-md-6 col-lg">
        <input type="search" name="q" class="form-control" placeholder="Buscar pelo título" aria-label="Título" value="<?= e($filtros['q']) ?>">
    </div>
    <div class="col-md-6 col-lg">
        <select name="tema" class="form-select" aria-label="Tema">
            <option value="">Todos os temas</option>
            <?php foreach ($temas as $t): ?>
                <option value="<?= (int) $t['id'] ?>" <?= $filtros['tema'] === (int) $t['id'] ? 'selected' : '' ?>><?= e($t['nome']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6 col-lg">
        <select name="tipo" class="form-select" aria-label="Tipo">
            <option value="">Todos os tipos</option>
            <?php foreach ($tipos as $valor => $texto): ?>
                <option value="<?= $valor ?>" <?= $filtros['tipo'] === $valor ? 'selected' : '' ?>><?= $texto ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php if (is_instrutor()): ?>
        <div class="col-md-6 col-lg">
            <select name="situacao" class="form-select" aria-label="Situação">
                <option value="">Todas as situações</option>
                <?php foreach (ConteudoValidator::SITUACOES as $valor => $texto): ?>
                    <option value="<?= $valor ?>" <?= $filtros['situacao'] === $valor ? 'selected' : '' ?>><?= $texto ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>
    <div class="col-12 col-lg-auto">
        <button class="btn btn-outline-success"><i class="bi bi-search"></i> Filtrar</button>
        <a href="<?= url('conteudo/index') ?>" class="btn btn-outline-secondary">Limpar</a>
    </div>
</form>

<?php if (!$conteudos): ?>
    <p class="text-center text-secondary py-4">Nenhum conteúdo encontrado.</p>
<?php elseif (is_instrutor()): ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Título</th>
                    <th class="d-none d-md-table-cell">Tema</th>
                    <th class="d-none d-md-table-cell">Tipo</th>
                    <th>Situação</th>
                    <th class="d-none d-lg-table-cell">Publicado em</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($conteudos as $c): ?>
                    <tr>
                        <td><a href="<?= url('conteudo/show/' . $c['id']) ?>" class="link-success"><?= e($c['titulo']) ?></a></td>
                        <td class="d-none d-md-table-cell"><?= e($c['tema_nome']) ?></td>
                        <td class="d-none d-md-table-cell"><?= e($tipos[$c['tipo']]) ?></td>
                        <td>
                            <span class="badge text-bg-<?= $c['situacao'] === 'publicado' ? 'success' : 'secondary' ?>">
                                <?= e(ConteudoValidator::SITUACOES[$c['situacao']]) ?>
                            </span>
                        </td>
                        <td class="d-none d-lg-table-cell"><?= formatar_data($c['publicado_em']) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('conteudo/edit/' . $c['id']) ?>" class="btn btn-sm btn-outline-success" title="Editar"><i class="bi bi-pencil"></i></a>
                            <form method="post" action="<?= url('conteudo/delete/' . $c['id']) ?>" class="d-inline" onsubmit="return confirm('Confirma a exclusão?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($conteudos as $c):
            // O resumo não mostra as marcações do texto
            $resumo = trim(preg_replace(['/\*\*|^(?:##|>|-) /mu', '/\s+/u'], ['', ' '], $c['texto'] ?? ''));
        ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            <span class="badge text-bg-warning"><?= e($tipos[$c['tipo']]) ?></span>
                            <span class="small text-secondary"><?= e($c['tema_nome']) ?></span>
                        </div>
                        <h2 class="h5 text-break"><?= e($c['titulo']) ?></h2>
                        <p class="text-secondary text-break"><?= e(mb_strimwidth($resumo, 0, 120, '...')) ?></p>
                        <a href="<?= url('conteudo/show/' . $c['id']) ?>" class="btn btn-success mt-auto"><i class="bi bi-book"></i> Estudar</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
