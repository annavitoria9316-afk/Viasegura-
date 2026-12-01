<?php
use App\Validators\ConteudoValidator;

$tipos = ConteudoValidator::TIPOS;
$ultima = count($aulas) - 1;
?>
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0 text-break">Aulas: <?= e($trilha['titulo']) ?></h1>
    <a href="<?= url('trilha/index') ?>" class="btn btn-outline-secondary">Voltar</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <?php if (!$aulas): ?>
            <p class="text-secondary">Esta trilha ainda não tem aulas.</p>
        <?php endif; ?>
        <ul class="list-group">
            <?php foreach ($aulas as $i => $a): ?>
                <li class="list-group-item d-flex flex-wrap align-items-center gap-2">
                    <span class="fw-bold"><?= $i + 1 ?>.</span>
                    <div class="flex-grow-1 text-break w-50">
                        <?= e($a['titulo']) ?><br>
                        <span class="badge text-bg-warning"><?= e($tipos[$a['tipo']]) ?></span>
                        <?php if ($a['situacao'] === 'rascunho'): ?>
                            <span class="badge text-bg-secondary">Rascunho</span>
                        <?php endif; ?>
                    </div>
                    <div class="text-nowrap ms-auto">
                        <?php foreach (['cima' => ['↑', 'Subir', $i === 0], 'baixo' => ['↓', 'Descer', $i === $ultima]] as $direcao => [$seta, $texto, $travado]): ?>
                            <form method="post" action="<?= url('trilha/moverAula/' . $a['id'] . '/' . $direcao) ?>" class="d-inline"><?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary" title="<?= $texto ?>" aria-label="<?= $texto ?>" <?= $travado ? 'disabled' : '' ?>><?= $seta ?></button></form>
                        <?php endforeach; ?>
                        <form method="post" action="<?= url('trilha/removerAula/' . $a['id']) ?>" class="d-inline" onsubmit="return confirm('Remover esta aula da trilha? O progresso dos alunos nela será perdido.')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" title="Remover"><i class="bi bi-trash"></i></button></form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <h2 class="h5">Adicionar aula</h2>
                <?php if (!$disponiveis): ?>
                    <p class="text-secondary mb-0">Todos os conteúdos já estão na trilha.</p>
                <?php else: ?>
                    <form method="post" action="<?= url('trilha/adicionarAula/' . $trilha['id']) ?>">
                        <?= csrf_field() ?>
                        <label for="conteudo_id" class="form-label">Conteúdo</label>
                        <select name="conteudo_id" id="conteudo_id" class="form-select mb-3" required>
                            <option value="">Escolha...</option>
                            <?php foreach ($disponiveis as $tema => $conteudos): ?>
                                <optgroup label="<?= e((string) $tema) ?>">
                                    <?php foreach ($conteudos as $c): ?>
                                        <option value="<?= (int) $c['id'] ?>"><?= e($c['titulo']) ?> (<?= e($tipos[$c['tipo']]) ?><?= $c['situacao'] === 'rascunho' ? ', rascunho' : '' ?>)</option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-success"><i class="bi bi-plus-lg"></i> Adicionar</button>
                    </form>
                    <p class="form-text mb-0">Conteúdo em rascunho só aparece para o aluno depois de publicado.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
