<?php use App\Validators\ConteudoValidator; ?>
<?= csrf_field() ?>
<div class="row g-3">
    <div class="col-12">
        <label for="titulo" class="form-label">Título</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-type" aria-hidden="true"></i></span>
            <input type="text" name="titulo" id="titulo" maxlength="200" required
                   class="form-control<?= campo_invalido($errors, 'titulo') ?>" value="<?= old($old, 'titulo') ?>">
            <?= erro_campo($errors, 'titulo') ?>
        </div>
    </div>
    <div class="col-md-4">
        <label for="tipo" class="form-label">Tipo</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-collection" aria-hidden="true"></i></span>
            <select name="tipo" id="tipo" class="form-select<?= campo_invalido($errors, 'tipo') ?>">
                <option value="">Escolha...</option>
                <?php foreach (ConteudoValidator::TIPOS as $valor => $texto): ?>
                    <option value="<?= $valor ?>" data-icone="<?= icone_tipo($valor) ?>" <?= ($old['tipo'] ?? '') === $valor ? 'selected' : '' ?>><?= $texto ?></option>
                <?php endforeach; ?>
            </select>
            <?= erro_campo($errors, 'tipo') ?>
        </div>
    </div>
    <div class="col-md-4">
        <label for="tema_id" class="form-label">Tema</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-tags" aria-hidden="true"></i></span>
            <select name="tema_id" id="tema_id" class="form-select<?= campo_invalido($errors, 'tema_id') ?>">
                <option value="">Escolha...</option>
                <?php foreach ($temas as $t): ?>
                    <option value="<?= (int) $t['id'] ?>" data-icone="<?= icone_tema($t['nome']) ?>" <?= (int) ($old['tema_id'] ?? 0) === (int) $t['id'] ? 'selected' : '' ?>><?= e($t['nome']) ?></option>
                <?php endforeach; ?>
            </select>
            <?= erro_campo($errors, 'tema_id') ?>
        </div>
    </div>
    <div class="col-md-4">
        <label for="situacao" class="form-label">Situação</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-eye" aria-hidden="true"></i></span>
            <select name="situacao" id="situacao" class="form-select<?= campo_invalido($errors, 'situacao') ?>">
                <?php foreach (ConteudoValidator::SITUACOES as $valor => $texto): ?>
                    <option value="<?= $valor ?>" data-icone="<?= $valor === 'publicado' ? 'eye' : 'eye-slash' ?>" <?= ($old['situacao'] ?? 'rascunho') === $valor ? 'selected' : '' ?>><?= $texto ?></option>
                <?php endforeach; ?>
            </select>
            <?= erro_campo($errors, 'situacao') ?>
        </div>
    </div>
    <div class="col-12">
        <label for="video_url" class="form-label">Link do vídeo</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-youtube" aria-hidden="true"></i></span>
            <input type="url" name="video_url" id="video_url" maxlength="255" placeholder="https://www.youtube.com/watch?v=..."
                   class="form-control<?= campo_invalido($errors, 'video_url') ?>" value="<?= old($old, 'video_url') ?>">
            <?= erro_campo($errors, 'video_url') ?>
        </div>
        <div class="form-text">Obrigatório na videoaula. Só links do YouTube.</div>
    </div>
    <div class="col-12">
        <label for="texto" class="form-label">Texto</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-text-paragraph" aria-hidden="true"></i></span>
            <textarea name="texto" id="texto" rows="10"
                      class="form-control<?= campo_invalido($errors, 'texto') ?>"><?= old($old, 'texto') ?></textarea>
            <?= erro_campo($errors, 'texto') ?>
        </div>
        <div class="form-text">Use <code>## </code> para subtítulo, <code>**texto**</code> para destacar, <code>&gt; </code> para caixa de atenção e <code>- </code> para lista.</div>
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-success"><i class="bi bi-check-lg" aria-hidden="true"></i> Salvar</button>
    <a href="<?= url('conteudo/index') ?>" class="btn btn-outline-secondary">Cancelar</a>
</div>
