<?php
// Mostra o $texto do conteúdo com as marcações: ## subtítulo, > atenção, - lista e **destaque**

// Escapa primeiro e só depois aplica o destaque, para nunca imprimir HTML vindo do banco
$destacar = fn (string $trecho): string => preg_replace(
    '/\*\*(.+?)\*\*/u',
    '<mark class="fw-semibold px-1">$1</mark>',
    e($trecho)
);
$naLista = false;

foreach (preg_split('/\r\n|\r|\n/', $texto ?? '') as $linha) {
    $linha = trim($linha);
    $ehItem = str_starts_with($linha, '- ');

    // Abre a lista no primeiro item e fecha quando aparece outra coisa
    if ($ehItem !== $naLista) {
        echo $ehItem ? '<ul>' : '</ul>';
        $naLista = $ehItem;
    }

    if ($linha === '') {
        continue;
    }

    if ($ehItem) {
        echo '<li>' . $destacar(substr($linha, 2)) . '</li>';
    } elseif (str_starts_with($linha, '## ')) {
        echo '<h2 class="h5 mt-4 mb-2">' . $destacar(substr($linha, 3)) . '</h2>';
    } elseif (str_starts_with($linha, '> ')) {
        echo '<div class="alert alert-warning rounded-4 d-flex gap-2"><i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>'
            . '<div>' . $destacar(substr($linha, 2)) . '</div></div>';
    } else {
        echo '<p>' . $destacar($linha) . '</p>';
    }
}

if ($naLista) {
    echo '</ul>';
}
