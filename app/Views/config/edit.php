<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-4">Configurações do site</h1>
        <form method="post" action="<?= url('config/update') ?>" novalidate>
            <?= csrf_field() ?>
            <?php foreach (['nome_site' => 'Nome do site', 'titulo_home' => 'Título da página inicial'] as $campo => $rotulo): ?>
                <div class="mb-3">
                    <label for="<?= $campo ?>" class="form-label"><?= $rotulo ?></label>
                    <input type="text" name="<?= $campo ?>" id="<?= $campo ?>" maxlength="<?= $limites[$campo] ?>"
                           class="form-control<?= campo_invalido($errors, $campo) ?>" value="<?= old($old, $campo) ?>">
                    <?= erro_campo($errors, $campo) ?>
                </div>
            <?php endforeach; ?>
            <div class="mb-3">
                <label for="texto_home" class="form-label">Texto da página inicial</label>
                <textarea name="texto_home" id="texto_home" rows="3" maxlength="<?= $limites['texto_home'] ?>"
                          class="form-control<?= campo_invalido($errors, 'texto_home') ?>"><?= old($old, 'texto_home') ?></textarea>
                <?= erro_campo($errors, 'texto_home') ?>
            </div>
            <div class="mb-3">
                <label for="texto_rodape" class="form-label">Texto do rodapé</label>
                <input type="text" name="texto_rodape" id="texto_rodape" maxlength="<?= $limites['texto_rodape'] ?>"
                       class="form-control<?= campo_invalido($errors, 'texto_rodape') ?>" value="<?= old($old, 'texto_rodape') ?>">
                <?= erro_campo($errors, 'texto_rodape') ?>
            </div>
            <div class="mb-4">
                <label for="cor_principal" class="form-label">Cor principal</label>
                <input type="color" name="cor_principal" id="cor_principal"
                       class="form-control form-control-color<?= campo_invalido($errors, 'cor_principal') ?>" value="<?= old($old, 'cor_principal') ?>">
                <?= erro_campo($errors, 'cor_principal') ?>
                <div class="form-text">Usada no menu e nos botões. Prefira cores escuras, porque o texto é branco.</div>
            </div>
            <button class="btn btn-success">Salvar</button>
            <a href="<?= url('admin/index') ?>" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>
