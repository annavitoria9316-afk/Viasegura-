<?php
// Título padrão das páginas.
// $icone: nome do Bootstrap Icon; $titulo: texto; $subtitulo e $acoes (HTML dos botões) são opcionais.
?>
<header class="cabecalho-pagina d-flex flex-wrap gap-3 justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3 cabecalho-texto">
        <span class="icone-redondo"><i class="bi bi-<?= e($icone) ?>" aria-hidden="true"></i></span>
        <div class="cabecalho-texto">
            <h1 class="h3 mb-0 text-break"><?= e($titulo) ?></h1>
            <?php if (!empty($subtitulo)): ?>
                <p class="text-secondary mb-0 text-break"><?= e($subtitulo) ?></p>
            <?php endif; ?>
        </div>
    </div>
    <?php if (!empty($acoes)): ?>
        <div class="d-flex flex-wrap gap-2"><?= $acoes ?></div>
    <?php endif; ?>
</header>
<?php unset($icone, $titulo, $subtitulo, $acoes); // não sobra nada para o próximo uso ?>
