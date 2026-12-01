<?php

declare(strict_types=1);

// Ponto de entrada único do sistema (front controller)

$raiz = dirname(__DIR__);

require $raiz . '/app/Config/config.php';

date_default_timezone_set('America/Bahia');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

$caminho = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');

// BASE_URL: '' no php -S ou '/pasta' quando o projeto fica em subpasta do Apache
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if (!str_starts_with($caminho . '/', $base . '/')) {
    $base = preg_replace('#/public$#', '', $base);
}
define('BASE_URL', $base);

// Autoload: App\Models\Tema -> app/Models/Tema.php
spl_autoload_register(function (string $classe) use ($raiz): void {
    if (str_starts_with($classe, 'App\\')) {
        $arquivo = $raiz . '/app/' . str_replace('\\', '/', substr($classe, 4)) . '.php';
        if (is_file($arquivo)) {
            require $arquivo;
        }
    }
});

require $raiz . '/app/helpers.php';

// Mostra a página 404 e encerra
function pagina_404(string $raiz): never
{
    http_response_code(404);
    $title = 'Página não encontrada';

    ob_start();
    require $raiz . '/app/Views/errors/404.php';
    $content = ob_get_clean();

    require $raiz . '/app/Views/layouts/main.php';
    exit;
}

// A rota vem do .htaccess (?url=) ou do caminho da URL (php -S)
$rota = $_GET['url'] ?? substr($caminho, strlen(BASE_URL));
$rota = is_string($rota) ? trim($rota, '/') : '';
$partes = $rota === '' ? [] : explode('/', $rota);

$nome = $partes[0] ?? 'home';
$metodo = $partes[1] ?? 'index';
$parametros = array_slice($partes, 2);

if (!preg_match('/^[a-z]+$/i', $nome) || !preg_match('/^[a-z]\w*$/i', $metodo)) {
    pagina_404($raiz);
}

$classe = 'App\\Controllers\\' . ucfirst($nome) . 'Controller';

// Só métodos públicos do controller podem ser abertos pela URL
if (!class_exists($classe) || !method_exists($classe, $metodo)) {
    pagina_404($raiz);
}
$acao = new ReflectionMethod($classe, $metodo);
if (!$acao->isPublic() || $acao->isStatic()) {
    pagina_404($raiz);
}

// Confere a quantidade de parâmetros e converte os do tipo int
$esperados = $acao->getParameters();
if (count($parametros) < $acao->getNumberOfRequiredParameters() || count($parametros) > count($esperados)) {
    pagina_404($raiz);
}
foreach ($parametros as $i => $valor) {
    if ((string) $esperados[$i]->getType() === 'int') {
        if (!ctype_digit($valor)) {
            pagina_404($raiz);
        }
        $parametros[$i] = (int) $valor;
    }
}

(new $classe())->$metodo(...$parametros);
