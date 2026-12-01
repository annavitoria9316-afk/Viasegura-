<?= csrf_field() ?>
<div class="mb-3">
    <label for="nome" class="form-label">Nome</label>
    <div class="input-group has-validation">
        <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
        <input type="text" name="nome" id="nome" maxlength="80" required
               class="form-control<?= campo_invalido($errors, 'nome') ?>" value="<?= old($old, 'nome') ?>">
        <?= erro_campo($errors, 'nome') ?>
    </div>
</div>
<div class="mb-3">
    <label for="descricao" class="form-label">Descrição</label>
    <div class="input-group has-validation">
        <span class="input-group-text"><i class="bi bi-card-text" aria-hidden="true"></i></span>
        <textarea name="descricao" id="descricao" rows="3" maxlength="500"
                  class="form-control<?= campo_invalido($errors, 'descricao') ?>"><?= old($old, 'descricao') ?></textarea>
        <?= erro_campo($errors, 'descricao') ?>
    </div>
</div>
<button class="btn btn-success"><i class="bi bi-check-lg" aria-hidden="true"></i> Salvar</button>
<a href="<?= url('tema/index') ?>" class="btn btn-outline-secondary"><i class="bi bi-x-lg" aria-hidden="true"></i> Cancelar</a>
