<?php
$icone = 'sliders';
$titulo = 'Configurações do site';
$subtitulo = 'Mude o nome, os textos e a cor do site.';
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <?php require __DIR__ . '/../partials/cabecalho.php'; ?>
        <div class="card card-via sem-hover">
            <div class="card-body p-4">
                <form method="post" action="<?= url('config/update') ?>" novalidate>
                    <?= csrf_field() ?>
                    <?php foreach (['nome_site' => 'Nome do site', 'titulo_home' => 'Título da página inicial'] as $campo => $rotulo): ?>
                        <div class="mb-3">
                            <label for="<?= $campo ?>" class="form-label"><?= $rotulo ?></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text"><i class="bi bi-<?= $campo === 'nome_site' ? 'shop-window' : 'house' ?>" aria-hidden="true"></i></span>
                                <input type="text" name="<?= $campo ?>" id="<?= $campo ?>" maxlength="<?= $limites[$campo] ?>"
                                       class="form-control<?= campo_invalido($errors, $campo) ?>" value="<?= old($old, $campo) ?>">
                                <?= erro_campo($errors, $campo) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <div class="mb-3">
                        <label for="texto_home" class="form-label">Texto da página inicial</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-card-text" aria-hidden="true"></i></span>
                            <textarea name="texto_home" id="texto_home" rows="3" maxlength="<?= $limites['texto_home'] ?>"
                                      class="form-control<?= campo_invalido($errors, 'texto_home') ?>"><?= old($old, 'texto_home') ?></textarea>
                            <?= erro_campo($errors, 'texto_home') ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="texto_rodape" class="form-label">Texto do rodapé</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-layout-text-window-reverse" aria-hidden="true"></i></span>
                            <input type="text" name="texto_rodape" id="texto_rodape" maxlength="<?= $limites['texto_rodape'] ?>"
                                   class="form-control<?= campo_invalido($errors, 'texto_rodape') ?>" value="<?= old($old, 'texto_rodape') ?>">
                            <?= erro_campo($errors, 'texto_rodape') ?>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="cor_principal" class="form-label">Cor principal</label>
                        <input type="color" name="cor_principal" id="cor_principal"
                               class="form-control form-control-color<?= campo_invalido($errors, 'cor_principal') ?>" value="<?= old($old, 'cor_principal') ?>">
                        <?= erro_campo($errors, 'cor_principal') ?>
                        <div class="form-text">Usada no menu e nos botões. Prefira cores escuras, porque o texto é branco.</div>
                        <div class="previa-cor mt-3" id="previa-cor" style="--cor-previa: <?= old($old, 'cor_principal') ?>">
                            <div class="previa-menu">
                                <img src="<?= asset('img/logo.svg') ?>" alt="" width="24" height="24">
                                <strong class="text-break" data-previa-nome><?= old($old, 'nome_site') ?></strong>
                            </div>
                            <div class="faixa-pista" aria-hidden="true"></div>
                            <div class="p-3">
                                <span class="previa-botao"><i class="bi bi-check-lg" aria-hidden="true"></i> Botão de exemplo</span>
                                <span class="previa-codigo small text-secondary ms-2" data-previa-codigo><?= old($old, 'cor_principal') ?></span>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-success"><i class="bi bi-check-lg" aria-hidden="true"></i> Salvar</button>
                    <a href="<?= url('admin/index') ?>" class="btn btn-outline-secondary"><i class="bi bi-x-lg" aria-hidden="true"></i> Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
