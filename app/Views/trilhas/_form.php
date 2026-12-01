<?= csrf_field() ?>
<div class="mb-3">
    <label for="titulo" class="form-label">Título</label>
    <div class="input-group has-validation">
        <span class="input-group-text"><i class="bi bi-type" aria-hidden="true"></i></span>
        <input type="text" name="titulo" id="titulo" maxlength="150" required
               class="form-control<?= campo_invalido($errors, 'titulo') ?>" value="<?= old($old, 'titulo') ?>">
        <?= erro_campo($errors, 'titulo') ?>
    </div>
</div>
<div class="mb-3">
    <label for="descricao" class="form-label">Descrição</label>
    <div class="input-group has-validation">
        <span class="input-group-text"><i class="bi bi-text-paragraph" aria-hidden="true"></i></span>
        <textarea name="descricao" id="descricao" rows="3" maxlength="2000"
                  class="form-control<?= campo_invalido($errors, 'descricao') ?>"><?= old($old, 'descricao') ?></textarea>
        <?= erro_campo($errors, 'descricao') ?>
    </div>
</div>
<div class="mb-3">
    <label for="tema_id" class="form-label">Tema</label>
    <div class="input-group has-validation">
        <span class="input-group-text"><i class="bi bi-tags" aria-hidden="true"></i></span>
        <select name="tema_id" id="tema_id" class="form-select<?= campo_invalido($errors, 'tema_id') ?>">
            <option value="">Sem tema</option>
            <?php foreach ($temas as $t): ?>
                <option value="<?= (int) $t['id'] ?>" data-icone="<?= icone_tema($t['nome']) ?>" <?= (int) ($old['tema_id'] ?? 0) === (int) $t['id'] ? 'selected' : '' ?>><?= e($t['nome']) ?></option>
            <?php endforeach; ?>
        </select>
        <?= erro_campo($errors, 'tema_id') ?>
    </div>
</div>
<div class="form-check form-switch mb-4">
    <input type="checkbox" name="publicada" id="publicada" value="1" class="form-check-input" <?= ($old['publicada'] ?? 0) ? 'checked' : '' ?>>
    <label for="publicada" class="form-check-label">Publicada (aparece para os alunos)</label>
</div>
<button class="btn btn-success"><i class="bi bi-check-lg" aria-hidden="true"></i> Salvar</button>
<a href="<?= url('trilha/index') ?>" class="btn btn-outline-secondary">Cancelar</a>
