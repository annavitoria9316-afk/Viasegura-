<?= csrf_field() ?>
<div class="mb-3">
    <label for="nome" class="form-label">Nome</label>
    <input type="text" name="nome" id="nome" maxlength="80" required
           class="form-control<?= campo_invalido($errors, 'nome') ?>" value="<?= old($old, 'nome') ?>">
    <?= erro_campo($errors, 'nome') ?>
</div>
<div class="mb-3">
    <label for="descricao" class="form-label">Descrição</label>
    <textarea name="descricao" id="descricao" rows="3" maxlength="500"
              class="form-control<?= campo_invalido($errors, 'descricao') ?>"><?= old($old, 'descricao') ?></textarea>
    <?= erro_campo($errors, 'descricao') ?>
</div>
<button class="btn btn-success">Salvar</button>
<a href="<?= url('tema/index') ?>" class="btn btn-outline-secondary">Cancelar</a>
