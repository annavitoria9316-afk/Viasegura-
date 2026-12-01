<div class="row justify-content-center">
    <div class="col-lg-9">
        <h1 class="h3 mb-3">Resultado do simulado</h1>

        <div class="card text-center mb-4">
            <div class="card-body">
                <p class="text-secondary mb-1">
                    <?= e($simulado['tema'] ?? 'Todos os temas') ?> · <?= formatar_data($simulado['feito_em'], true) ?>
                </p>
                <p class="display-4 mb-0"><?= number_format((float) $simulado['nota'], 2, ',', '') ?></p>
                <p class="mb-2"><?= (int) $simulado['acertos'] ?> acertos de <?= (int) $simulado['total_questoes'] ?></p>
                <span class="badge fs-6 text-bg-<?= $aprovado ? 'success' : 'danger' ?>"><?= $aprovado ? 'Aprovado' : 'Reprovado' ?></span>
            </div>
        </div>

        <?php if (count($respostas) < (int) $simulado['total_questoes']): ?>
            <div class="alert alert-info">Algumas questões deste simulado foram excluídas do sistema e não aparecem abaixo.</div>
        <?php endif; ?>

        <?php foreach ($respostas as $i => $r): ?>
            <div class="card mb-3 border-<?= $r['acertou'] ? 'success' : 'danger' ?>">
                <div class="card-header d-flex justify-content-between">
                    <span class="fw-semibold">Questão <?= $i + 1 ?></span>
                    <span class="text-<?= $r['acertou'] ? 'success' : 'danger' ?>">
                        <i class="bi bi-<?= $r['acertou'] ? 'check-circle-fill' : 'x-circle-fill' ?>"></i>
                        <?= $r['acertou'] ? 'Acertou' : 'Errou' ?>
                    </span>
                </div>
                <div class="card-body">
                    <p><?= nl2br(e($r['enunciado'])) ?></p>
                    <ul class="list-group mb-3">
                        <?php foreach (['a', 'b', 'c', 'd'] as $minuscula):
                            $letra = strtoupper($minuscula);
                            $correta = $letra === $r['correta'];
                            $marcada = $letra === $r['resposta_marcada'];
                            // Verde para a correta, vermelho para a marcada errada
                            $cor = $correta ? ' list-group-item-success' : ($marcada ? ' list-group-item-danger' : '');
                        ?>
                            <li class="list-group-item<?= $cor ?>">
                                <strong><?= $letra ?>)</strong> <?= e($r["alternativa_$minuscula"]) ?>
                                <?php if ($correta): ?><span class="badge text-bg-success">Correta</span><?php endif; ?>
                                <?php if ($marcada): ?><span class="badge text-bg-secondary">Sua resposta</span><?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php if ($r['resposta_marcada'] === null): ?>
                        <p class="text-danger">Sua resposta: em branco</p>
                    <?php endif; ?>
                    <p class="mb-0 text-secondary"><strong>Explicação:</strong> <?= nl2br(e($r['explicacao'])) ?></p>
                </div>
            </div>
        <?php endforeach; ?>

        <a href="<?= url('simulado/novo') ?>" class="btn btn-success">Novo simulado</a>
        <a href="<?= url('simulado/historico') ?>" class="btn btn-outline-secondary">Meu histórico</a>
    </div>
</div>
