<?php
use App\Validators\FormularioValidator;

// Card de um campo. Serve para os campos já montados e para o <template> copiado pelo JavaScript
$card = function (string $n, array $campo) use ($errors, $travado): void {
    $tipo = $campo['tipo'] ?? 'texto';
    $comOpcoes = in_array($tipo, FormularioValidator::COM_OPCOES, true);
?>
    <div class="card card-via sem-hover cartao-campo mb-3" data-campo>
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold d-flex align-items-center gap-2">
                <span class="icone-redondo icone-pequeno"><i class="bi bi-<?= icone_campo($tipo) ?>" data-icone-tipo aria-hidden="true"></i></span>
                <span>Campo <span data-numero><?= (int) $n + 1 ?></span></span>
            </span>
            <?php if (!$travado): ?>
                <span class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-secondary" data-acao="subir" data-bs-toggle="tooltip" title="Subir" aria-label="Subir"><i class="bi bi-arrow-up" aria-hidden="true"></i></button>
                    <button type="button" class="btn btn-outline-secondary" data-acao="descer" data-bs-toggle="tooltip" title="Descer" aria-label="Descer"><i class="bi bi-arrow-down" aria-hidden="true"></i></button>
                    <button type="button" class="btn btn-outline-danger" data-acao="remover" data-bs-toggle="tooltip" title="Remover" aria-label="Remover campo"><i class="bi bi-trash" aria-hidden="true"></i></button>
                </span>
            <?php endif; ?>
        </div>
        <div class="card-body row g-3">
            <div class="col-md-7">
                <label class="form-label" for="rotulo_<?= $n ?>">Rótulo</label>
                <div class="input-group has-validation">
                    <span class="input-group-text"><i class="bi bi-question-circle" aria-hidden="true"></i></span>
                    <input type="text" name="campos[<?= $n ?>][rotulo]" id="rotulo_<?= $n ?>" maxlength="150"
                           class="form-control<?= campo_invalido($errors, "campos.$n.rotulo") ?>" value="<?= e($campo['rotulo'] ?? '') ?>">
                    <?= erro_campo($errors, "campos.$n.rotulo") ?>
                </div>
            </div>
            <div class="col-md-5">
                <label class="form-label" for="tipo_<?= $n ?>">Tipo</label>
                <div class="input-group has-validation">
                    <span class="input-group-text"><i class="bi bi-<?= icone_campo($tipo) ?>" aria-hidden="true"></i></span>
                    <select name="campos[<?= $n ?>][tipo]" id="tipo_<?= $n ?>" data-tipo
                            class="form-select<?= campo_invalido($errors, "campos.$n.tipo") ?>">
                        <?php foreach (FormularioValidator::TIPOS as $valor => $texto): ?>
                            <option value="<?= $valor ?>" data-icone="<?= icone_campo($valor) ?>" <?= $tipo === $valor ? 'selected' : '' ?>><?= $texto ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= erro_campo($errors, "campos.$n.tipo") ?>
                </div>
            </div>
            <div class="col-12<?= $comOpcoes ? '' : ' d-none' ?>" data-opcoes>
                <label class="form-label" for="opcoes_<?= $n ?>">Opções (uma por linha)</label>
                <textarea name="campos[<?= $n ?>][opcoes]" id="opcoes_<?= $n ?>" rows="3"
                          class="form-control<?= campo_invalido($errors, "campos.$n.opcoes") ?>"><?= e($campo['opcoes'] ?? '') ?></textarea>
                <?= erro_campo($errors, "campos.$n.opcoes") ?>
            </div>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input type="checkbox" name="campos[<?= $n ?>][obrigatorio]" value="1" id="obrigatorio_<?= $n ?>"
                           class="form-check-input" <?= !empty($campo['obrigatorio']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="obrigatorio_<?= $n ?>">Obrigatório</label>
                </div>
            </div>
        </div>
    </div>
<?php }; ?>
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
        <span class="input-group-text"><i class="bi bi-card-text" aria-hidden="true"></i></span>
        <textarea name="descricao" id="descricao" rows="2" maxlength="2000"
                  class="form-control<?= campo_invalido($errors, 'descricao') ?>"><?= old($old, 'descricao') ?></textarea>
        <?= erro_campo($errors, 'descricao') ?>
    </div>
</div>
<?php foreach (['ativo' => 'Ativo (aparece para responder)', 'uma_resposta' => 'Aceita só uma resposta por pessoa'] as $campo => $texto): ?>
    <div class="form-check form-switch mb-2">
        <input type="checkbox" name="<?= $campo ?>" id="<?= $campo ?>" value="1" class="form-check-input"
               <?= ($old[$campo] ?? 1) ? 'checked' : '' ?>>
        <label for="<?= $campo ?>" class="form-check-label"><?= $texto ?></label>
    </div>
<?php endforeach; ?>

<h2 class="h5 mt-4 mb-3"><i class="bi bi-list-check text-success" aria-hidden="true"></i> Campos</h2>
<?php if ($travado): ?>
    <div class="alert alert-info">
        Este formulário já tem respostas, por isso os campos estão travados: mudar ou apagar um campo
        estragaria as respostas que as pessoas já enviaram.
    </div>
<?php endif; ?>
<?php if (isset($errors['campos'])): ?>
    <div class="alert alert-danger"><?= e($errors['campos']) ?></div>
<?php endif; ?>

<fieldset id="campos" <?= $travado ? 'disabled' : '' ?>>
    <?php foreach ($campos as $n => $campo) { $card((string) $n, $campo); } ?>
</fieldset>

<?php if (!$travado): ?>
    <template id="modelo-campo"><?php $card('__N__', []); ?></template>
    <button type="button" id="adicionar-campo" class="btn btn-outline-success"><i class="bi bi-plus-lg"></i> Adicionar campo</button>
    <script src="<?= asset('js/formularios.js') ?>"></script>
<?php endif; ?>

<div class="mt-4">
    <button class="btn btn-success"><i class="bi bi-check-lg" aria-hidden="true"></i> Salvar</button>
    <a href="<?= url('formulario/index') ?>" class="btn btn-outline-secondary"><i class="bi bi-x-lg" aria-hidden="true"></i> Cancelar</a>
</div>
