<?php
// Campos compartilhados por cadastro, edição e perfil.
// $cadastro: mostra CPF e nascimento, e a senha é obrigatória.
// $mostrarPerfil: mostra a escolha aluno/instrutor.
?>
<?= csrf_field() ?>
<div class="row g-3">
    <div class="col-md-6">
        <label for="nome" class="form-label">Nome</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-person" aria-hidden="true"></i></span>
            <input type="text" name="nome" id="nome" maxlength="100" required
                   class="form-control<?= campo_invalido($errors, 'nome') ?>" value="<?= old($old, 'nome') ?>">
            <?= erro_campo($errors, 'nome') ?>
        </div>
    </div>
    <div class="col-md-6">
        <label for="sobrenome" class="form-label">Sobrenome</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-person" aria-hidden="true"></i></span>
            <input type="text" name="sobrenome" id="sobrenome" maxlength="100" required
                   class="form-control<?= campo_invalido($errors, 'sobrenome') ?>" value="<?= old($old, 'sobrenome') ?>">
            <?= erro_campo($errors, 'sobrenome') ?>
        </div>
    </div>
    <div class="col-12">
        <label for="email" class="form-label">E-mail</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-envelope" aria-hidden="true"></i></span>
            <input type="email" name="email" id="email" maxlength="150" required
                   class="form-control<?= campo_invalido($errors, 'email') ?>" value="<?= old($old, 'email') ?>">
            <?= erro_campo($errors, 'email') ?>
        </div>
    </div>

    <?php if ($cadastro): ?>
        <div class="col-md-6">
            <label for="cpf" class="form-label">CPF</label>
            <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-credit-card-2-front" aria-hidden="true"></i></span>
                <input type="text" name="cpf" id="cpf" data-mask="cpf" inputmode="numeric" placeholder="000.000.000-00" required
                       class="form-control<?= campo_invalido($errors, 'cpf') ?>" value="<?= e(formatar_cpf($old['cpf'] ?? '')) ?>">
                <?= erro_campo($errors, 'cpf') ?>
            </div>
        </div>
        <div class="col-md-6">
            <label for="data_nascimento" class="form-label">Data de nascimento</label>
            <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-calendar-event" aria-hidden="true"></i></span>
                <input type="date" name="data_nascimento" id="data_nascimento" max="<?= date('Y-m-d') ?>" required
                       class="form-control<?= campo_invalido($errors, 'data_nascimento') ?>" value="<?= old($old, 'data_nascimento') ?>">
                <?= erro_campo($errors, 'data_nascimento') ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($mostrarPerfil): ?>
        <div class="col-12">
            <label for="perfil" class="form-label">Perfil</label>
            <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
                <select name="perfil" id="perfil" class="form-select<?= campo_invalido($errors, 'perfil') ?>">
                    <?php foreach (['aluno' => 'Aluno', 'instrutor' => 'Instrutor'] as $valor => $texto): ?>
                        <option value="<?= $valor ?>" <?= ($old['perfil'] ?? 'aluno') === $valor ? 'selected' : '' ?>><?= $texto ?></option>
                    <?php endforeach; ?>
                </select>
                <?= erro_campo($errors, 'perfil') ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="col-md-6">
        <label for="senha" class="form-label"><?= $cadastro ? 'Senha' : 'Nova senha' ?></label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-lock" aria-hidden="true"></i></span>
            <input type="password" name="senha" id="senha" minlength="8" maxlength="72" autocomplete="new-password"
                   class="form-control<?= campo_invalido($errors, 'senha') ?>" <?= $cadastro ? 'required' : '' ?>>
            <button type="button" class="btn btn-outline-secondary" data-mostrar-senha="senha" aria-label="Mostrar senha" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
            <?= erro_campo($errors, 'senha') ?>
        </div>
        <?php if ($cadastro): ?>
            <div class="forca-senha d-none" data-forca-senha="senha">
                <div class="progress mt-2" aria-hidden="true"><div class="progress-bar"></div></div>
                <span class="small" aria-live="polite"></span>
            </div>
        <?php endif; ?>
        <div class="form-text"><?= $cadastro ? 'Mínimo de 8 caracteres.' : 'Deixe em branco para manter a senha atual.' ?></div>
    </div>
    <div class="col-md-6">
        <label for="senha_confirmacao" class="form-label">Confirme a senha</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-lock-fill" aria-hidden="true"></i></span>
            <input type="password" name="senha_confirmacao" id="senha_confirmacao" maxlength="72" autocomplete="new-password"
                   class="form-control<?= campo_invalido($errors, 'senha_confirmacao') ?>" <?= $cadastro ? 'required' : '' ?>>
            <button type="button" class="btn btn-outline-secondary" data-mostrar-senha="senha_confirmacao" aria-label="Mostrar senha" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
            <?= erro_campo($errors, 'senha_confirmacao') ?>
        </div>
    </div>
</div>
