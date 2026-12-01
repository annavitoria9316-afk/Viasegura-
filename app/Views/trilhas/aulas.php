<?php
use App\Validators\ConteudoValidator;

$tipos = ConteudoValidator::TIPOS;
$ultima = count($aulas) - 1;

$icone = 'list-ol';
$titulo = 'Aulas: ' . $trilha['titulo'];
$subtitulo = 'Adicione os conteúdos e coloque na ordem certa.';
$acoes = '<a href="' . url('trilha/index') . '" class="btn btn-outline-secondary"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar</a>';
require __DIR__ . '/../partials/cabecalho.php';
?>

<div class="row g-4">
    <div class="col-lg-7">
        <?php if (!$aulas): ?>
            <div class="card-via sem-hover estado-vazio">
                <i class="bi bi-collection-play" aria-hidden="true"></i>
                <p class="mb-0">Esta trilha ainda não tem aulas. Adicione a primeira!</p>
            </div>
        <?php endif; ?>
        <ol class="linha-tempo list-unstyled mb-0">
            <?php foreach ($aulas as $i => $a): ?>
                <li>
                    <span class="marco-aula" aria-hidden="true"><?= $i + 1 ?></span>
                    <div class="card-via sem-hover flex-grow-1 cabecalho-texto p-3 d-flex flex-wrap align-items-center gap-2">
                        <div class="aula-texto text-break">
                            <?= e($a['titulo']) ?><br>
                            <span class="badge text-bg-warning"><i class="bi bi-<?= icone_tipo($a['tipo']) ?>" aria-hidden="true"></i> <?= e($tipos[$a['tipo']]) ?></span>
                            <?php if ($a['situacao'] === 'rascunho'): ?>
                                <span class="badge text-bg-secondary"><i class="bi bi-eye-slash" aria-hidden="true"></i> Rascunho</span>
                            <?php endif; ?>
                        </div>
                        <div class="text-nowrap">
                            <?php foreach (['cima' => ['arrow-up', 'Subir', $i === 0], 'baixo' => ['arrow-down', 'Descer', $i === $ultima]] as $direcao => [$seta, $texto, $travado]): ?>
                                <form method="post" action="<?= url('trilha/moverAula/' . $a['id'] . '/' . $direcao) ?>" class="d-inline"><?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="<?= $texto ?>" aria-label="<?= $texto ?> a aula <?= $i + 1 ?>" <?= $travado ? 'disabled' : '' ?>><i class="bi bi-<?= $seta ?>" aria-hidden="true"></i></button></form>
                            <?php endforeach; ?>
                            <form method="post" action="<?= url('trilha/removerAula/' . $a['id']) ?>" class="d-inline" data-confirm="Remover esta aula da trilha? O progresso dos alunos nela será perdido."><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Remover" aria-label="Remover a aula <?= $i + 1 ?>"><i class="bi bi-trash" aria-hidden="true"></i></button></form>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>

    <div class="col-lg-5">
        <div class="card card-via sem-hover">
            <div class="card-body">
                <h2 class="h5"><i class="bi bi-plus-circle texto-destaque" aria-hidden="true"></i> Adicionar aula</h2>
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
                        <button class="btn btn-success"><i class="bi bi-plus-lg" aria-hidden="true"></i> Adicionar</button>
                    </form>
                    <p class="form-text mb-0">Conteúdo em rascunho só aparece para o aluno depois de publicado.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
