<?php // Campos compartilhados por cadastro e edição ?>
<?= csrf_field() ?>
<div class="row g-3">
    <div class="col-12">
        <label for="tema_id" class="form-label">Tema</label>
        <select name="tema_id" id="tema_id" class="form-select<?= campo_invalido($errors, 'tema_id') ?>" required>
            <option value="">Escolha um tema</option>
            <?php foreach ($temas as $t): ?>
                <option value="<?= (int) $t['id'] ?>" <?= (int) ($old['tema_id'] ?? 0) === (int) $t['id'] ? 'selected' : '' ?>><?= e($t['nome']) ?></option>
            <?php endforeach; ?>
        </select>
        <?= erro_campo($errors, 'tema_id') ?>
    </div>

    <div class="col-12">
        <label for="enunciado" class="form-label">Enunciado</label>
        <textarea name="enunciado" id="enunciado" rows="3" maxlength="5000" required
                  class="form-control<?= campo_invalido($errors, 'enunciado') ?>"><?= old($old, 'enunciado') ?></textarea>
        <?= erro_campo($errors, 'enunciado') ?>
    </div>

    <?php foreach (['a', 'b', 'c', 'd'] as $letra): $campo = "alternativa_$letra"; ?>
        <div class="col-md-6">
            <label for="<?= $campo ?>" class="form-label">Alternativa <?= strtoupper($letra) ?></label>
            <input type="text" name="<?= $campo ?>" id="<?= $campo ?>" maxlength="500" required
                   class="form-control<?= campo_invalido($errors, $campo) ?>" value="<?= old($old, $campo) ?>">
            <?= erro_campo($errors, $campo) ?>
        </div>
    <?php endforeach; ?>

    <div class="col-md-6">
        <label for="correta" class="form-label">Alternativa correta</label>
        <select name="correta" id="correta" class="form-select<?= campo_invalido($errors, 'correta') ?>" required>
            <option value="">Escolha a letra</option>
            <?php foreach (['A', 'B', 'C', 'D'] as $letra): ?>
                <option value="<?= $letra ?>" <?= ($old['correta'] ?? '') === $letra ? 'selected' : '' ?>><?= $letra ?></option>
            <?php endforeach; ?>
        </select>
        <?= erro_campo($errors, 'correta') ?>
    </div>

    <div class="col-12">
        <label for="explicacao" class="form-label">Explicação</label>
        <textarea name="explicacao" id="explicacao" rows="3" maxlength="5000" required
                  class="form-control<?= campo_invalido($errors, 'explicacao') ?>"><?= old($old, 'explicacao') ?></textarea>
        <?= erro_campo($errors, 'explicacao') ?>
        <div class="form-text">Aparece para o aluno no resultado do simulado.</div>
    </div>
</div>
