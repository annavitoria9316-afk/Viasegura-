<?php
$icone = 'ui-checks';
$titulo = 'Formulários';
$subtitulo = 'Conte para a gente o que você achou.';
require __DIR__ . '/../partials/cabecalho.php';
?>

<?php if (!$formularios): ?>
    <div class="card-via sem-hover estado-vazio">
        <i class="bi bi-ui-checks" aria-hidden="true"></i>
        <p>Nenhum formulário disponível no momento. Volte mais tarde!</p>
        <a href="<?= url('home/index') ?>" class="btn btn-success"><i class="bi bi-house" aria-hidden="true"></i> Voltar ao início</a>
    </div>
<?php endif; ?>

<div class="row g-3">
    <?php foreach ($formularios as $f): $fechado = $f['uma_resposta'] && $f['respondido']; ?>
        <div class="col-md-6 col-lg-4">
            <div class="card card-via h-100 revelar">
                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge text-bg-warning"><i class="bi bi-question-circle" aria-hidden="true"></i> <?= (int) $f['total_campos'] ?> <?= (int) $f['total_campos'] === 1 ? 'pergunta' : 'perguntas' ?></span>
                        <?php if ($fechado): ?>
                            <span class="badge text-bg-success"><i class="bi bi-check-circle" aria-hidden="true"></i> Respondido</span>
                        <?php endif; ?>
                    </div>
                    <span class="icone-redondo mb-3"><i class="bi bi-<?= $fechado ? 'check2-circle' : 'clipboard-check' ?>" aria-hidden="true"></i></span>
                    <h2 class="h5 text-break"><?= e($f['titulo']) ?></h2>
                    <p class="text-secondary text-break"><?= e(mb_strimwidth($f['descricao'] ?? '', 0, 150, '...')) ?></p>
                    <?php if (!$fechado): ?>
                        <a href="<?= url('formulario/responder/' . $f['id']) ?>" class="btn btn-success mt-auto"><i class="bi bi-pencil-square"></i> Responder</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
