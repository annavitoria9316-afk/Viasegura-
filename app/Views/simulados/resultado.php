<?php
$nota = number_format((float) $simulado['nota'], 2, ',', '');
$temaId = (int) ($simulado['tema_id'] ?? 0);
$sufixoTema = $temaId ? '?tema=' . $temaId : '';

$icone = 'clipboard-check';
$titulo = 'Resultado do simulado';
$subtitulo = ($simulado['tema'] ?? 'Todos os temas') . ' · ' . formatar_data($simulado['feito_em'], true);
$acoes = '<a href="' . url('simulado/historico') . '" class="btn btn-outline-success"><i class="bi bi-clock-history" aria-hidden="true"></i> Meu histórico</a>';
require __DIR__ . '/../partials/cabecalho.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <section class="card-via sem-hover overflow-hidden text-center mb-4 <?= $aprovado ? 'resultado-bom' : 'resultado-ruim' ?>">
            <div class="faixa-pista" aria-hidden="true"></div>
            <div class="p-4">
                <div class="circulo-nota mx-auto mb-3" style="--progresso: <?= round((float) $simulado['nota'] * 10, 1) ?>%">
                    <div class="circulo-miolo">
                        <i class="bi bi-<?= $aprovado ? 'trophy-fill' : 'arrow-repeat' ?>" aria-hidden="true"></i>
                        <strong class="nota-grande"><span class="visually-hidden">Nota </span><?= $nota ?></strong>
                    </div>
                </div>
                <p class="mb-2"><span class="badge fs-6 text-bg-<?= $aprovado ? 'success' : 'danger' ?>"><i class="bi bi-<?= $aprovado ? 'check-circle' : 'x-circle' ?>" aria-hidden="true"></i> <?= $aprovado ? 'Aprovado' : 'Reprovado' ?></span></p>
                <h2 class="h4"><?= $aprovado ? 'Parabéns, você mandou bem!' : 'Não foi dessa vez. Tente de novo!' ?></h2>
                <p class="text-secondary"><?= (int) $simulado['acertos'] ?> <?= (int) $simulado['acertos'] === 1 ? 'acerto' : 'acertos' ?> de <?= (int) $simulado['total_questoes'] ?> questões</p>
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    <a href="<?= url('simulado/novo' . $sufixoTema) ?>" class="btn btn-success"><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Fazer outro simulado</a>
                    <a href="<?= url('conteudo/index' . $sufixoTema) ?>" class="btn btn-outline-success"><i class="bi bi-book" aria-hidden="true"></i> <?= $temaId ? 'Estudar este tema' : 'Estudar os conteúdos' ?></a>
                </div>
            </div>
        </section>

        <h2 class="h4 mb-3">Correção</h2>

        <?php if (count($respostas) < (int) $simulado['total_questoes']): ?>
            <div class="alert alert-info rounded-4"><i class="bi bi-info-circle" aria-hidden="true"></i> Algumas questões deste simulado foram excluídas do sistema e não aparecem abaixo.</div>
        <?php endif; ?>

        <?php foreach ($respostas as $i => $r): ?>
            <section class="card-via sem-hover questao-corrigida <?= $r['acertou'] ? 'resultado-bom' : 'resultado-ruim' ?> p-3 p-md-4 mb-3 revelar">
                <h3 class="h6 d-flex justify-content-between gap-2">
                    <span>Questão <?= $i + 1 ?></span>
                    <span class="texto-resultado"><i class="bi bi-<?= $r['acertou'] ? 'check-circle-fill' : 'x-circle-fill' ?>" aria-hidden="true"></i> <?= $r['acertou'] ? 'Acertou' : 'Errou' ?></span>
                </h3>
                <p class="fw-bold text-break"><?= nl2br(e($r['enunciado'])) ?></p>
                <ul class="list-unstyled">
                    <?php foreach (['a', 'b', 'c', 'd'] as $minuscula):
                        $letra = strtoupper($minuscula);
                        $correta = $letra === $r['correta'];
                        $marcada = $letra === $r['resposta_marcada'];
                        // Verde para a correta, vermelho para a marcada errada
                        $classe = $correta ? ' certa' : ($marcada ? ' errada' : '');
                    ?>
                        <li class="alternativa parada<?= $classe ?>">
                            <span class="letra-alternativa"><?= $letra ?></span>
                            <span class="cabecalho-texto text-break flex-grow-1">
                                <?= e($r["alternativa_$minuscula"]) ?>
                                <?php if ($correta || $marcada): ?>
                                    <span class="d-block">
                                        <?php if ($correta): ?><span class="badge text-bg-success"><i class="bi bi-check-lg" aria-hidden="true"></i> Correta</span><?php endif; ?>
                                        <?php if ($marcada): ?><span class="badge text-bg-<?= $correta ? 'secondary' : 'danger' ?>"><i class="bi bi-<?= $correta ? 'person-check' : 'x-lg' ?>" aria-hidden="true"></i> Sua resposta</span><?php endif; ?>
                                    </span>
                                <?php endif; ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <?php if ($r['resposta_marcada'] === null): ?>
                    <p class="text-danger"><i class="bi bi-dash-circle" aria-hidden="true"></i> Você deixou esta questão em branco.</p>
                <?php endif; ?>
                <details class="explicacao" <?= $r['acertou'] ? '' : 'open' ?>>
                    <summary class="fw-bold"><i class="bi bi-lightbulb" aria-hidden="true"></i> Explicação</summary>
                    <p class="mb-0 mt-2 text-break"><?= nl2br(e($r['explicacao'])) ?></p>
                </details>
            </section>
        <?php endforeach; ?>
    </div>
</div>
