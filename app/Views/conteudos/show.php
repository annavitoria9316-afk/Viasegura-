<?php use App\Validators\ConteudoValidator; ?>
<div class="row justify-content-center">
    <article class="col-lg-8">
        <div class="mb-2">
            <span class="badge text-bg-warning"><?= e(ConteudoValidator::TIPOS[$conteudo['tipo']]) ?></span>
            <span class="badge text-bg-success"><?= e($conteudo['tema_nome']) ?></span>
            <?php if ($conteudo['situacao'] === 'rascunho'): ?>
                <span class="badge text-bg-secondary">Rascunho</span>
            <?php endif; ?>
        </div>

        <h1 class="h2 text-break"><?= e($conteudo['titulo']) ?></h1>
        <p class="text-secondary">
            Por <?= e($conteudo['autor_nome']) ?>
            <?php if ($conteudo['publicado_em']): ?>
                · Publicado em <?= formatar_data($conteudo['publicado_em'], true) ?>
            <?php endif; ?>
        </p>

        <?php if ($video): ?>
            <div class="ratio ratio-16x9 mb-4">
                <iframe src="<?= e($video) ?>" title="<?= e($conteudo['titulo']) ?>"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        <?php endif; ?>

        <div class="conteudo-texto text-break mb-4">
            <?php $texto = $conteudo['texto']; require __DIR__ . '/_texto.php'; ?>
        </div>

        <a href="<?= url('simulado/novo') ?>" class="btn btn-success"><i class="bi bi-pencil-square"></i> Fazer simulado deste tema</a>
        <a href="<?= url('conteudo/index') ?>" class="btn btn-outline-secondary">Voltar</a>
        <?php if (is_instrutor()): ?>
            <a href="<?= url('conteudo/edit/' . $conteudo['id']) ?>" class="btn btn-outline-success">Editar</a>
        <?php endif; ?>
    </article>
</div>
