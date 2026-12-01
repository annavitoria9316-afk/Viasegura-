<?php
$total = count($questoes);

$icone = 'pencil-square';
$titulo = 'Simulado';
$subtitulo = 'Marque uma alternativa em cada questão. Questão em branco conta como erro.';
require __DIR__ . '/../partials/cabecalho.php';
?>

<form method="post" action="<?= url('simulado/corrigir') ?>" id="form-simulado">
    <?= csrf_field() ?>

    <div class="barra-simulado card-via sem-hover p-3 mb-4">
        <p class="fw-bold mb-1" aria-live="polite"><i class="bi bi-list-check texto-destaque" aria-hidden="true"></i> <span data-respondidas>0 de <?= $total ?> respondidas</span></p>
        <div class="progress mb-2" role="progressbar" aria-label="Questões respondidas" aria-valuenow="0" aria-valuemin="0" aria-valuemax="<?= $total ?>">
            <div class="progress-bar bg-success" style="width: 0%"></div>
        </div>
        <nav class="d-flex flex-wrap gap-1 gap-sm-2" aria-label="Ir para a questão">
            <?php foreach ($questoes as $i => $q): ?>
                <a href="#questao-<?= $i + 1 ?>" class="bolinha" aria-label="Questão <?= $i + 1 ?>, em branco"><?= $i + 1 ?></a>
            <?php endforeach; ?>
        </nav>
    </div>

    <?php foreach ($questoes as $i => $q): ?>
        <fieldset class="card-via sem-hover questao p-3 p-md-4 mb-4" id="questao-<?= $i + 1 ?>" tabindex="-1">
            <legend class="h6 texto-destaque">Questão <?= $i + 1 ?> de <?= $total ?></legend>
            <p class="fw-bold text-break"><?= nl2br(e($q['enunciado'])) ?></p>
            <?php foreach (['a', 'b', 'c', 'd'] as $letra): ?>
                <label class="alternativa">
                    <input type="radio" class="visually-hidden" name="respostas[<?= (int) $q['id'] ?>]" value="<?= strtoupper($letra) ?>">
                    <span class="letra-alternativa"><?= strtoupper($letra) ?></span>
                    <span class="cabecalho-texto text-break"><?= e($q["alternativa_$letra"]) ?></span>
                </label>
            <?php endforeach; ?>
        </fieldset>
    <?php endforeach; ?>

    <div class="d-grid d-sm-block">
        <button class="btn btn-success btn-lg"><i class="bi bi-check2-circle" aria-hidden="true"></i> Enviar respostas</button>
    </div>
</form>

<div class="modal fade" id="modal-em-branco" tabindex="-1" aria-labelledby="titulo-em-branco" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-body text-center p-4">
                <span class="icone-redondo icone-laranja mb-3"><i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i></span>
                <h2 class="h5" id="titulo-em-branco">Faltam respostas</h2>
                <p class="text-secondary" data-mensagem></p>
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal"><i class="bi bi-arrow-left" aria-hidden="true"></i> Revisar</button>
                    <button type="button" class="btn btn-outline-secondary" data-enviar>Enviar mesmo assim</button>
                </div>
            </div>
        </div>
    </div>
</div>
