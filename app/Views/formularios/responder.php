<?php
// Tipos que usam um <input> comum: tipo do campo => type do HTML
$inputs = ['texto' => 'text', 'numero' => 'number', 'email' => 'email', 'data' => 'date'];
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-1 text-break"><?= e($formulario['titulo']) ?></h1>
        <p class="text-secondary text-break"><?= nl2br(e($formulario['descricao'])) ?></p>
        <p class="small text-secondary">Os campos com <span class="text-danger">*</span> são obrigatórios.</p>

        <form method="post" action="<?= url('formulario/enviar/' . $formulario['id']) ?>" novalidate>
            <?= csrf_field() ?>
            <?php foreach ($campos as $c):
                $id = 'campo_' . $c['id'];
                $nome = 'respostas[' . $c['id'] . ']';
                $valor = $respostas[$c['id']] ?? '';
                $invalido = campo_invalido($errors, $id);
                // Radio e checkbox têm um rótulo por opção; o título do grupo não aponta para um input
                $emGrupo = in_array($c['tipo'], ['multipla', 'sim_nao'], true);
                $opcoes = $c['tipo'] === 'sim_nao' ? ['Sim', 'Não'] : $c['lista'];
            ?>
                <div class="mb-4" <?= $emGrupo ? 'role="group" aria-labelledby="titulo_' . $id . '"' : '' ?>>
                    <label class="form-label fw-semibold text-break" <?= $emGrupo ? 'id="titulo_' . $id . '"' : 'for="' . $id . '"' ?>>
                        <?= e($c['rotulo']) ?><?php if ($c['obrigatorio']): ?> <span class="text-danger">*</span><?php endif; ?>
                    </label>

                    <?php if (isset($inputs[$c['tipo']])): ?>
                        <input type="<?= $inputs[$c['tipo']] ?>" name="<?= $nome ?>" id="<?= $id ?>" class="form-control<?= $invalido ?>"
                               value="<?= e($valor) ?>" <?= $c['tipo'] === 'numero' ? 'step="any"' : '' ?> <?= $c['tipo'] === 'texto' ? 'maxlength="255"' : '' ?>>
                    <?php elseif ($c['tipo'] === 'texto_longo'): ?>
                        <textarea name="<?= $nome ?>" id="<?= $id ?>" rows="4" maxlength="5000" class="form-control<?= $invalido ?>"><?= e($valor) ?></textarea>
                    <?php elseif ($c['tipo'] === 'selecao'): ?>
                        <select name="<?= $nome ?>" id="<?= $id ?>" class="form-select<?= $invalido ?>">
                            <option value="">Escolha...</option>
                            <?php foreach ($opcoes as $opcao): ?>
                                <option value="<?= e($opcao) ?>" <?= $valor === $opcao ? 'selected' : '' ?>><?= e($opcao) ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: $varias = $c['tipo'] === 'multipla'; ?>
                        <div class="<?= trim($invalido) ?>">
                            <?php foreach ($opcoes as $i => $opcao): ?>
                                <div class="form-check">
                                    <input type="<?= $varias ? 'checkbox' : 'radio' ?>" name="<?= $nome . ($varias ? '[]' : '') ?>"
                                           id="<?= $id . '_' . $i ?>" value="<?= e($opcao) ?>" class="form-check-input<?= $invalido ?>"
                                           <?= in_array($opcao, explode(';', $valor), true) ? 'checked' : '' ?>>
                                    <label for="<?= $id . '_' . $i ?>" class="form-check-label"><?= e($opcao) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <?= erro_campo($errors, $id) ?>
                </div>
            <?php endforeach; ?>

            <button class="btn btn-success">Enviar respostas</button>
            <a href="<?= url('formulario/disponiveis') ?>" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>
