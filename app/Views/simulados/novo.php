<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="h3 mb-1">Novo simulado</h1>
        <p class="text-secondary">O simulado tem 10 questões sorteadas. Escolha o tema para começar.</p>

        <form method="post" action="<?= url('simulado/gerar') ?>">
            <?= csrf_field() ?>
            <div class="list-group mb-4">
                <label class="list-group-item d-flex align-items-center gap-2">
                    <input type="radio" name="tema_id" value="" class="form-check-input m-0" checked>
                    <span class="flex-grow-1">Todos os temas</span>
                    <span class="badge text-bg-success"><?= $contagem['total'] ?> questões</span>
                </label>
                <?php foreach ($contagem['temas'] as $t): ?>
                    <label class="list-group-item d-flex align-items-center gap-2">
                        <input type="radio" name="tema_id" value="<?= (int) $t['id'] ?>" class="form-check-input m-0">
                        <span class="flex-grow-1"><?= e($t['nome']) ?></span>
                        <span class="badge text-bg-secondary"><?= (int) $t['quantidade'] ?> questões</span>
                    </label>
                <?php endforeach; ?>
            </div>
            <div class="d-grid d-sm-block"><button class="btn btn-success btn-lg"><i class="bi bi-play-fill"></i> Começar simulado</button></div>
        </form>
    </div>
</div>
