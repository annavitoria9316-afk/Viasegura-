<?php use App\Validators\AvisoValidator; ?>
<?= csrf_field() ?>
<div class="row g-3">
    <div class="col-12">
        <label for="titulo" class="form-label">Título</label>
        <input type="text" name="titulo" id="titulo" maxlength="120" required
               class="form-control<?= campo_invalido($errors, 'titulo') ?>" value="<?= old($old, 'titulo') ?>">
        <?= erro_campo($errors, 'titulo') ?>
    </div>
    <div class="col-12">
        <label for="mensagem" class="form-label">Mensagem</label>
        <textarea name="mensagem" id="mensagem" rows="3" maxlength="1000" required
                  class="form-control<?= campo_invalido($errors, 'mensagem') ?>"><?= old($old, 'mensagem') ?></textarea>
        <?= erro_campo($errors, 'mensagem') ?>
    </div>
    <?php foreach (['tipo' => ['Tipo', AvisoValidator::TIPOS], 'publico' => ['Quem vai ver', AvisoValidator::PUBLICOS]] as $campo => [$rotulo, $opcoes]): ?>
        <div class="col-md-6">
            <label for="<?= $campo ?>" class="form-label"><?= $rotulo ?></label>
            <select name="<?= $campo ?>" id="<?= $campo ?>" class="form-select<?= campo_invalido($errors, $campo) ?>">
                <?php foreach ($opcoes as $valor => $texto): ?>
                    <option value="<?= $valor ?>" <?= ($old[$campo] ?? '') === $valor ? 'selected' : '' ?>><?= $texto ?></option>
                <?php endforeach; ?>
            </select>
            <?= erro_campo($errors, $campo) ?>
        </div>
    <?php endforeach; ?>
    <?php foreach (['inicio' => 'Início (opcional)', 'fim' => 'Fim (opcional)'] as $campo => $rotulo): ?>
        <div class="col-md-6">
            <label for="<?= $campo ?>" class="form-label"><?= $rotulo ?></label>
            <input type="date" name="<?= $campo ?>" id="<?= $campo ?>"
                   class="form-control<?= campo_invalido($errors, $campo) ?>" value="<?= old($old, $campo) ?>">
            <?= erro_campo($errors, $campo) ?>
        </div>
    <?php endforeach; ?>
    <div class="col-12">
        <div class="form-check form-switch">
            <input type="checkbox" name="ativo" id="ativo" value="1" class="form-check-input" <?= ($old['ativo'] ?? 1) ? 'checked' : '' ?>>
            <label for="ativo" class="form-check-label">Ativo (aparece no período escolhido)</label>
        </div>
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-success">Salvar</button>
    <a href="<?= url('aviso/index') ?>" class="btn btn-outline-secondary">Cancelar</a>
</div>
