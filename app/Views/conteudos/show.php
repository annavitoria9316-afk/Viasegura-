<?php
use App\Models\Conteudo;
use App\Validators\ConteudoValidator;

// Tempo de leitura: 200 palavras por minuto, no mínimo 1
$palavras = preg_match_all('/\S*[\pL\pN]\S*/u', $conteudo['texto'] ?? '');
$minutos = max(1, (int) ceil($palavras / 200));
$proximo = Conteudo::proximoDoTema((int) $conteudo['tema_id'], $conteudo['titulo'], (int) $conteudo['id']);
?>
<div class="barra-leitura" id="barra-leitura" aria-hidden="true"><span></span></div>

<div class="row justify-content-center">
    <article class="col-lg-8" id="artigo">
        <?php
        $icone = icone_tipo($conteudo['tipo']);
        $titulo = $conteudo['titulo'];
        require __DIR__ . '/../partials/cabecalho.php';
        ?>

        <div class="d-flex flex-wrap gap-2 mb-2">
            <span class="badge text-bg-warning"><i class="bi bi-<?= icone_tipo($conteudo['tipo']) ?>" aria-hidden="true"></i> <?= e(ConteudoValidator::TIPOS[$conteudo['tipo']]) ?></span>
            <span class="badge badge-tema text-wrap"><i class="bi bi-<?= icone_tema($conteudo['tema_nome']) ?>" aria-hidden="true"></i> <?= e($conteudo['tema_nome']) ?></span>
            <?php if ($conteudo['situacao'] === 'rascunho'): ?>
                <span class="badge text-bg-secondary"><i class="bi bi-eye-slash" aria-hidden="true"></i> Rascunho</span>
            <?php endif; ?>
        </div>
        <p class="text-secondary d-flex flex-wrap column-gap-3">
            <span class="text-break"><i class="bi bi-person" aria-hidden="true"></i> Por <?= e($conteudo['autor_nome']) ?></span>
            <?php if ($conteudo['publicado_em']): ?>
                <span><i class="bi bi-calendar3" aria-hidden="true"></i> Publicado em <?= formatar_data($conteudo['publicado_em'], true) ?></span>
            <?php endif; ?>
            <span><i class="bi bi-clock" aria-hidden="true"></i> <?= $minutos ?> min de leitura</span>
        </p>

        <?php if ($video): ?>
            <div class="ratio ratio-16x9 rounded-4 overflow-hidden mb-4">
                <iframe src="<?= e($video) ?>" title="<?= e($conteudo['titulo']) ?>"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        <?php endif; ?>

        <div class="card-via sem-hover conteudo-texto text-break p-3 p-md-4 mb-4">
            <?php $texto = $conteudo['texto']; require __DIR__ . '/_texto.php'; ?>
        </div>

        <?php if ($proximo !== null): ?>
            <a href="<?= url('conteudo/show/' . $proximo['id']) ?>" class="card-via d-flex align-items-center gap-3 p-3 mb-4 text-reset text-decoration-none">
                <span class="icone-redondo"><i class="bi bi-<?= icone_tipo($proximo['tipo']) ?>" aria-hidden="true"></i></span>
                <span class="flex-grow-1 cabecalho-texto">
                    <span class="d-block small text-secondary">Próximo conteúdo deste tema</span>
                    <span class="fw-bold text-break"><?= e($proximo['titulo']) ?></span>
                </span>
                <i class="bi bi-arrow-right fs-4" aria-hidden="true"></i>
            </a>
        <?php endif; ?>

        <div class="d-flex flex-wrap gap-2">
            <a href="<?= url('simulado/novo?tema=' . (int) $conteudo['tema_id']) ?>" class="btn btn-success"><i class="bi bi-pencil-square" aria-hidden="true"></i> Fazer simulado deste tema</a>
            <?php if (is_instrutor()): ?>
                <a href="<?= url('conteudo/edit/' . $conteudo['id']) ?>" class="btn btn-outline-success"><i class="bi bi-pencil" aria-hidden="true"></i> Editar</a>
            <?php endif; ?>
            <a href="<?= url('conteudo/index') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>
        </div>
    </article>
</div>
