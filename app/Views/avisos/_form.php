<?php use App\Validators\AvisoValidator; ?>
<?= csrf_field() ?>
<div class="row g-3">
    <div class="col-12">
        <label for="titulo" class="form-label">Título</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-type" aria-hidden="true"></i></span>
            <input type="text" name="titulo" id="titulo" maxlength="120" required
                   class="form-control<?= campo_invalido($errors, 'titulo') ?>" value="<?= old($old, 'titulo') ?>">
            <?= erro_campo($errors, 'titulo') ?>
        </div>
    </div>
    <div class="col-12">
        <label for="mensagem" class="form-label">Mensagem</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-chat-left-text" aria-hidden="true"></i></span>
            <textarea name="mensagem" id="mensagem" rows="3" maxlength="1000" required
                      class="form-control<?= campo_invalido($errors, 'mensagem') ?>"><?= old($old, 'mensagem') ?></textarea>
            <?= erro_campo($errors, 'mensagem') ?>
        </div>
    </div>
    <?php foreach (['tipo' => ['Tipo', AvisoValidator::TIPOS], 'publico' => ['Quem vai ver', AvisoValidator::PUBLICOS]] as $campo => [$rotulo, $opcoes]): ?>
        <div class="col-md-6">
            <label for="<?= $campo ?>" class="form-label"><?= $rotulo ?></label>
            <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-<?= $campo === 'tipo' ? icone_aviso($old['tipo'] ?? 'info') : 'people' ?>" aria-hidden="true"></i></span>
                <select name="<?= $campo ?>" id="<?= $campo ?>" class="form-select<?= campo_invalido($errors, $campo) ?>">
                    <?php foreach ($opcoes as $valor => $texto): ?>
                        <option value="<?= $valor ?>" <?= $campo === 'tipo' ? 'data-icone="' . icone_aviso($valor) . '"' : '' ?> <?= ($old[$campo] ?? '') === $valor ? 'selected' : '' ?>><?= $texto ?></option>
                    <?php endforeach; ?>
                </select>
                <?= erro_campo($errors, $campo) ?>
            </div>
        </div>
    <?php endforeach; ?>
    <?php foreach (['inicio' => 'Início (opcional)', 'fim' => 'Fim (opcional)'] as $campo => $rotulo): ?>
        <div class="col-md-6">
            <label for="<?= $campo ?>" class="form-label"><?= $rotulo ?></label>
            <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-calendar-event" aria-hidden="true"></i></span>
                <input type="date" name="<?= $campo ?>" id="<?= $campo ?>"
                       class="form-control<?= campo_invalido($errors, $campo) ?>" value="<?= old($old, $campo) ?>">
                <?= erro_campo($errors, $campo) ?>
            </div>
        </div>
    <?php endforeach; ?>
    <div class="col-12">
        <div class="form-check form-switch">
            <input type="checkbox" name="ativo" id="ativo" value="1" class="form-check-input" <?= ($old['ativo'] ?? 1) ? 'checked' : '' ?>>
            <label for="ativo" class="form-check-label">Ativo (aparece no período escolhido)</label>
        </div>
    </div>
</div>
<?php $tipo = isset(AvisoValidator::TIPOS[$old['tipo'] ?? '']) ? $old['tipo'] : 'info'; ?>
<h2 class="h6 mt-4"><i class="bi bi-eye" aria-hidden="true"></i> Como o aviso vai aparecer</h2>
<div class="alert alert-<?= $tipo ?> d-flex gap-3 rounded-4 text-break mb-0" data-previa-aviso>
    <i class="bi bi-<?= icone_aviso($tipo) ?> fs-4 lh-1" aria-hidden="true"></i>
    <div>
        <strong data-previa-titulo><?= old($old, 'titulo') ?: 'Título do aviso' ?></strong><br>
        <span class="previa-mensagem" data-previa-mensagem><?= old($old, 'mensagem') ?: 'A mensagem aparece aqui.' ?></span>
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-success"><i class="bi bi-check-lg" aria-hidden="true"></i> Salvar</button>
    <a href="<?= url('aviso/index') ?>" class="btn btn-outline-secondary"><i class="bi bi-x-lg" aria-hidden="true"></i> Cancelar</a>
</div>
