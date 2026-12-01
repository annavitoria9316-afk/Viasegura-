<?php
use App\Models\Conteudo;
use App\Validators\ConteudoValidator;

$tipos = ConteudoValidator::TIPOS;
$temFiltro = (bool) array_filter($filtros);

// Endereço da lista com um filtro trocado, mantendo os outros
$filtrar = function (string $campo, int|string $valor) use ($filtros): string {
    $parametros = array_filter([$campo => $valor] + $filtros);

    return e(url('conteudo/index') . ($parametros ? '?' . http_build_query($parametros) : ''));
};

$icone = 'journal-text';
$titulo = 'Conteúdos';
$subtitulo = is_instrutor() ? 'Cadastre e organize os conteúdos de estudo.' : 'Videoaulas, dicas e artigos sobre o trânsito.';
$acoes = is_instrutor() ? '<a href="' . url('conteudo/create') . '" class="btn btn-success"><i class="bi bi-plus-lg" aria-hidden="true"></i> Novo conteúdo</a>' : '';
require __DIR__ . '/../partials/cabecalho.php';
?>

<?php if (is_instrutor()): ?>
    <form method="get" action="<?= url('conteudo/index') ?>" class="row g-2 mb-4">
        <div class="col-md-6 col-lg">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input type="search" name="q" class="form-control" placeholder="Buscar pelo título" aria-label="Título" value="<?= e($filtros['q']) ?>">
            </div>
        </div>
        <div class="col-md-6 col-lg">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-tags" aria-hidden="true"></i></span>
                <select name="tema" class="form-select" aria-label="Tema">
                    <option value="">Todos os temas</option>
                    <?php foreach ($temas as $t): ?>
                        <option value="<?= (int) $t['id'] ?>" data-icone="<?= icone_tema($t['nome']) ?>" <?= $filtros['tema'] === (int) $t['id'] ? 'selected' : '' ?>><?= e($t['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="col-md-6 col-lg">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-collection" aria-hidden="true"></i></span>
                <select name="tipo" class="form-select" aria-label="Tipo">
                    <option value="">Todos os tipos</option>
                    <?php foreach ($tipos as $valor => $texto): ?>
                        <option value="<?= $valor ?>" data-icone="<?= icone_tipo($valor) ?>" <?= $filtros['tipo'] === $valor ? 'selected' : '' ?>><?= $texto ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="col-md-6 col-lg">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-eye" aria-hidden="true"></i></span>
                <select name="situacao" class="form-select" aria-label="Situação">
                    <option value="">Todas as situações</option>
                    <?php foreach (ConteudoValidator::SITUACOES as $valor => $texto): ?>
                        <option value="<?= $valor ?>" <?= $filtros['situacao'] === $valor ? 'selected' : '' ?>><?= $texto ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="col-12 col-lg-auto">
            <button class="btn btn-outline-success"><i class="bi bi-funnel" aria-hidden="true"></i> Filtrar</button>
            <a href="<?= url('conteudo/index') ?>" class="btn btn-outline-secondary">Limpar</a>
        </div>
    </form>
<?php else: ?>
    <form method="get" action="<?= url('conteudo/index') ?>" class="input-group mb-3" role="search">
        <?php if ($filtros['tema']): ?><input type="hidden" name="tema" value="<?= $filtros['tema'] ?>"><?php endif; ?>
        <?php if ($filtros['tipo']): ?><input type="hidden" name="tipo" value="<?= e($filtros['tipo']) ?>"><?php endif; ?>
        <input type="search" name="q" class="form-control form-control-lg" placeholder="Buscar pelo título" aria-label="Buscar pelo título" value="<?= e($filtros['q']) ?>">
        <button class="btn btn-success"><i class="bi bi-search" aria-hidden="true"></i> Buscar</button>
    </form>

    <nav class="d-flex flex-wrap gap-2 mb-2" aria-label="Filtrar por tema">
        <a href="<?= $filtrar('tema', 0) ?>" class="chip-via<?= $filtros['tema'] ? '' : ' ativo" aria-current="true' ?>"><i class="bi bi-grid" aria-hidden="true"></i> Todos os temas</a>
        <?php foreach ($temas as $t): ?>
            <a href="<?= $filtrar('tema', (int) $t['id']) ?>" class="chip-via<?= $filtros['tema'] === (int) $t['id'] ? ' ativo" aria-current="true' : '' ?>"><i class="bi bi-<?= icone_tema($t['nome']) ?>" aria-hidden="true"></i> <?= e($t['nome']) ?></a>
        <?php endforeach; ?>
    </nav>
    <nav class="d-flex flex-wrap gap-2 mb-4" aria-label="Filtrar por tipo">
        <a href="<?= $filtrar('tipo', '') ?>" class="chip-via<?= $filtros['tipo'] ? '' : ' ativo" aria-current="true' ?>"><i class="bi bi-collection" aria-hidden="true"></i> Todos os tipos</a>
        <?php foreach ($tipos as $valor => $texto): ?>
            <a href="<?= $filtrar('tipo', $valor) ?>" class="chip-via<?= $filtros['tipo'] === $valor ? ' ativo" aria-current="true' : '' ?>"><i class="bi bi-<?= icone_tipo($valor) ?>" aria-hidden="true"></i> <?= $texto ?></a>
        <?php endforeach; ?>
    </nav>
<?php endif; ?>

<?php if (!$conteudos): ?>
    <div class="card-via sem-hover estado-vazio">
        <i class="bi bi-search" aria-hidden="true"></i>
        <p>Nenhum conteúdo encontrado.</p>
        <?php if ($temFiltro): ?>
            <a href="<?= url('conteudo/index') ?>" class="btn btn-success">Ver todos os conteúdos</a>
        <?php elseif (is_instrutor()): ?>
            <a href="<?= url('conteudo/create') ?>" class="btn btn-success"><i class="bi bi-plus-lg" aria-hidden="true"></i> Cadastrar conteúdo</a>
        <?php endif; ?>
    </div>
<?php elseif (is_instrutor()): ?>
    <div class="card-via sem-hover tabela-via">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Título</th>
                    <th class="d-none d-md-table-cell">Tema</th>
                    <th class="d-none d-md-table-cell">Tipo</th>
                    <th class="d-none d-sm-table-cell">Situação</th>
                    <th class="d-none d-lg-table-cell">Publicado em</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($conteudos as $c):
                    $publicado = $c['situacao'] === 'publicado';
                    $situacao = ConteudoValidator::SITUACOES[$c['situacao']];
                ?>
                    <tr>
                        <td class="text-break">
                            <a href="<?= url('conteudo/show/' . $c['id']) ?>" class="link-success"><?= e($c['titulo']) ?></a>
                            <span class="d-block d-md-none small text-secondary"><i class="bi bi-<?= icone_tema($c['tema_nome']) ?>" aria-hidden="true"></i> <?= e($c['tema_nome']) ?> · <?= e($tipos[$c['tipo']]) ?></span>
                            <span class="d-block d-sm-none small"><?= e($situacao) ?></span>
                        </td>
                        <td class="d-none d-md-table-cell"><span class="badge badge-tema"><i class="bi bi-<?= icone_tema($c['tema_nome']) ?>" aria-hidden="true"></i> <?= e($c['tema_nome']) ?></span></td>
                        <td class="text-nowrap d-none d-md-table-cell"><i class="bi bi-<?= icone_tipo($c['tipo']) ?> texto-destaque" aria-hidden="true"></i> <?= e($tipos[$c['tipo']]) ?></td>
                        <td class="d-none d-sm-table-cell"><span class="badge text-bg-<?= $publicado ? 'success' : 'secondary' ?>"><i class="bi bi-<?= $publicado ? 'eye' : 'eye-slash' ?>" aria-hidden="true"></i> <?= e($situacao) ?></span></td>
                        <td class="d-none d-lg-table-cell"><?= formatar_data($c['publicado_em']) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('conteudo/edit/' . $c['id']) ?>" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" title="Editar" aria-label="Editar <?= e($c['titulo']) ?>"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                            <form method="post" action="<?= url('conteudo/delete/' . $c['id']) ?>" class="d-inline" data-confirm="Excluir o conteúdo “<?= e($c['titulo']) ?>”?"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Excluir" aria-label="Excluir <?= e($c['titulo']) ?>"><i class="bi bi-trash" aria-hidden="true"></i></button></form>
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
            $miniatura = $c['tipo'] === 'videoaula' ? Conteudo::youtubeMiniatura($c['video_url']) : null;
        ?>
            <div class="col-md-6 col-lg-4 revelar">
                <a href="<?= url('conteudo/show/' . $c['id']) ?>" class="card-via overflow-hidden d-flex flex-column h-100 text-reset text-decoration-none">
                    <span class="capa-conteudo capa-<?= e($c['tipo']) ?>">
                        <i class="bi bi-<?= icone_tipo($c['tipo']) ?>" aria-hidden="true"></i>
                        <?php if ($miniatura !== null): ?>
                            <img src="<?= e($miniatura) ?>" alt="" loading="lazy" width="480" height="360">
                            <span class="botao-play"><i class="bi bi-play-fill" aria-hidden="true"></i></span>
                        <?php endif; ?>
                    </span>
                    <span class="d-flex flex-column flex-grow-1 p-3">
                        <span class="d-flex flex-wrap gap-2 mb-2">
                            <span class="badge text-bg-warning"><i class="bi bi-<?= icone_tipo($c['tipo']) ?>" aria-hidden="true"></i> <?= e($tipos[$c['tipo']]) ?></span>
                            <span class="badge badge-tema text-wrap"><i class="bi bi-<?= icone_tema($c['tema_nome']) ?>" aria-hidden="true"></i> <?= e($c['tema_nome']) ?></span>
                        </span>
                        <span class="d-block h5 text-break"><?= e($c['titulo']) ?></span>
                        <span class="d-block text-secondary text-break mb-3"><?= e(mb_strimwidth($resumo, 0, 120, '...')) ?></span>
                        <span class="texto-destaque fw-bold mt-auto"><?= $c['tipo'] === 'videoaula' ? 'Assistir' : 'Estudar' ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                    </span>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
