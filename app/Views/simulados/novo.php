<?php
// Opções: [id do tema, nome, ícone, quantidade]. Id vazio = todos os temas
$opcoes = [['', 'Todos os temas', 'shuffle', $contagem['total']]];
foreach ($contagem['temas'] as $t) {
    $opcoes[] = [(string) $t['id'], $t['nome'], icone_tema($t['nome']), (int) $t['quantidade']];
}

// O simulado precisa de 10 questões (RN009)
$minimo = 10;
$liberadas = array_column(array_filter($opcoes, fn (array $o): bool => $o[3] >= $minimo), 0);

// ?tema=1 já deixa o tema marcado
$pedido = is_string($_GET['tema'] ?? null) ? $_GET['tema'] : '';
$marcada = in_array($pedido, $liberadas, true) ? $pedido : ($liberadas[0] ?? null);

$icone = 'pencil-square';
$titulo = 'Novo simulado';
$subtitulo = 'São 10 questões sorteadas. Escolha o tema para começar.';
require __DIR__ . '/../partials/cabecalho.php';
?>

<form method="post" action="<?= url('simulado/gerar') ?>">
    <?= csrf_field() ?>
    <fieldset class="row g-3 mb-4">
        <legend class="visually-hidden">Tema do simulado</legend>
        <?php foreach ($opcoes as [$id, $nome, $icone, $quantidade]): $livre = $quantidade >= $minimo; ?>
            <div class="col-sm-6 col-lg-4">
                <label class="card-via cartao-opcao d-flex align-items-center gap-3 h-100 p-3<?= $livre ? '' : ' sem-hover desabilitado' ?>">
                    <input type="radio" name="tema_id" value="<?= e($id) ?>" class="visually-hidden" required <?= $id === $marcada ? 'checked' : '' ?> <?= $livre ? '' : 'disabled' ?>>
                    <span class="icone-redondo icone-grande"><i class="bi bi-<?= $icone ?>" aria-hidden="true"></i></span>
                    <span class="flex-grow-1 cabecalho-texto">
                        <span class="d-block h5 mb-1 text-break"><?= e($nome) ?></span>
                        <span class="d-block text-secondary"><?= $quantidade ?> <?= $quantidade === 1 ? 'questão' : 'questões' ?></span>
                        <?php if (!$livre): ?>
                            <span class="d-block small"><i class="bi bi-lock-fill" aria-hidden="true"></i> Precisa de pelo menos <?= $minimo ?> questões</span>
                        <?php endif; ?>
                    </span>
                    <i class="bi bi-check-circle-fill marca-opcao" aria-hidden="true"></i>
                </label>
            </div>
        <?php endforeach; ?>
    </fieldset>
    <div class="d-grid d-sm-block">
        <button class="btn btn-success btn-lg" <?= $liberadas ? '' : 'disabled' ?>><i class="bi bi-play-fill" aria-hidden="true"></i> Começar simulado</button>
    </div>
</form>
