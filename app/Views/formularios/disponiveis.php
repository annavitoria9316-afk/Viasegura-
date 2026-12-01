<h1 class="h3 mb-4">Formulários</h1>

<?php if (!$formularios): ?>
    <p class="text-center text-secondary py-4">Nenhum formulário disponível no momento.</p>
<?php endif; ?>

<div class="row g-3">
    <?php foreach ($formularios as $f): $fechado = $f['uma_resposta'] && $f['respondido']; ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge text-bg-warning"><?= (int) $f['total_campos'] ?> <?= (int) $f['total_campos'] === 1 ? 'pergunta' : 'perguntas' ?></span>
                        <?php if ($fechado): ?>
                            <span class="badge text-bg-success">Respondido</span>
                        <?php endif; ?>
                    </div>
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
