<?php use App\Validators\ConteudoValidator; ?>
<?= csrf_field() ?>
<div class="row g-3">
    <div class="col-12">
        <label for="titulo" class="form-label">Título</label>
        <input type="text" name="titulo" id="titulo" maxlength="200" required
               class="form-control<?= campo_invalido($errors, 'titulo') ?>" value="<?= old($old, 'titulo') ?>">
        <?= erro_campo($errors, 'titulo') ?>
    </div>
    <div class="col-md-4">
        <label for="tipo" class="form-label">Tipo</label>
        <select name="tipo" id="tipo" class="form-select<?= campo_invalido($errors, 'tipo') ?>">
            <option value="">Escolha...</option>
            <?php foreach (ConteudoValidator::TIPOS as $valor => $texto): ?>
                <option value="<?= $valor ?>" <?= ($old['tipo'] ?? '') === $valor ? 'selected' : '' ?>><?= $texto ?></option>
            <?php endforeach; ?>
        </select>
        <?= erro_campo($errors, 'tipo') ?>
    </div>
    <div class="col-md-4">
        <label for="tema_id" class="form-label">Tema</label>
        <select name="tema_id" id="tema_id" class="form-select<?= campo_invalido($errors, 'tema_id') ?>">
            <option value="">Escolha...</option>
            <?php foreach ($temas as $t): ?>
                <option value="<?= (int) $t['id'] ?>" <?= (int) ($old['tema_id'] ?? 0) === (int) $t['id'] ? 'selected' : '' ?>><?= e($t['nome']) ?></option>
            <?php endforeach; ?>
        </select>
        <?= erro_campo($errors, 'tema_id') ?>
    </div>
    <div class="col-md-4">
        <label for="situacao" class="form-label">Situação</label>
        <select name="situacao" id="situacao" class="form-select<?= campo_invalido($errors, 'situacao') ?>">
            <?php foreach (ConteudoValidator::SITUACOES as $valor => $texto): ?>
                <option value="<?= $valor ?>" <?= ($old['situacao'] ?? 'rascunho') === $valor ? 'selected' : '' ?>><?= $texto ?></option>
            <?php endforeach; ?>
        </select>
        <?= erro_campo($errors, 'situacao') ?>
    </div>
    <div class="col-12">
        <label for="video_url" class="form-label">Link do vídeo</label>
        <input type="url" name="video_url" id="video_url" maxlength="255" placeholder="https://www.youtube.com/watch?v=..."
               class="form-control<?= campo_invalido($errors, 'video_url') ?>" value="<?= old($old, 'video_url') ?>">
        <?= erro_campo($errors, 'video_url') ?>
        <div class="form-text">Obrigatório na videoaula. Só links do YouTube.</div>
    </div>
    <div class="col-12">
        <label for="texto" class="form-label">Texto</label>
        <textarea name="texto" id="texto" rows="10"
                  class="form-control<?= campo_invalido($errors, 'texto') ?>"><?= old($old, 'texto') ?></textarea>
        <?= erro_campo($errors, 'texto') ?>
        <div class="form-text">Use <code>## </code> para subtítulo, <code>**texto**</code> para destacar, <code>&gt; </code> para caixa de atenção e <code>- </code> para lista.</div>
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-success">Salvar</button>
    <a href="<?= url('conteudo/index') ?>" class="btn btn-outline-secondary">Cancelar</a>
</div>
