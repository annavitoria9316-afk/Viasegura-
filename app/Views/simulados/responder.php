<div class="row justify-content-center">
    <div class="col-lg-9">
        <h1 class="h3 mb-1">Simulado</h1>
        <p class="text-secondary">Marque uma alternativa em cada questão. Questão em branco conta como erro.</p>

        <form method="post" action="<?= url('simulado/corrigir') ?>">
            <?= csrf_field() ?>
            <?php foreach ($questoes as $i => $q): ?>
                <div class="card mb-3">
                    <div class="card-header fw-semibold">Questão <?= $i + 1 ?></div>
                    <div class="card-body">
                        <p class="card-text"><?= nl2br(e($q['enunciado'])) ?></p>
                        <?php foreach (['a', 'b', 'c', 'd'] as $letra): $campo = 'q' . $q['id'] . $letra; ?>
                            <div class="form-check mb-2">
                                <input type="radio" class="form-check-input" id="<?= $campo ?>"
                                       name="respostas[<?= (int) $q['id'] ?>]" value="<?= strtoupper($letra) ?>">
                                <label class="form-check-label" for="<?= $campo ?>">
                                    <strong><?= strtoupper($letra) ?>)</strong> <?= e($q["alternativa_$letra"]) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="d-grid d-sm-block"><button class="btn btn-success btn-lg"><i class="bi bi-check2-circle"></i> Enviar respostas</button></div>
        </form>
    </div>
</div>
