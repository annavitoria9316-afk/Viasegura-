<?php
// A página 404 do index.php não passa pelo render(), por isso os valores são buscados aqui
$site ??= App\Models\Configuracao::todas();
$avisos ??= App\Models\Aviso::ativosPara(usuario_logado()['perfil'] ?? null);

$usuario = usuario_logado();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']); // a mensagem aparece uma vez só

// Links do menu conforme o perfil: rota => [texto, ícone]
if ($usuario === null) {
    $links = ['home/index' => ['Início', 'house']];
} elseif (is_instrutor()) {
    $links = [
        'admin/index'       => ['Administração', 'gear'],
        'painel/index'      => ['Painel', 'speedometer2'],
        'usuario/index'     => ['Usuários', 'people'],
        'tema/index'        => ['Temas', 'tags'],
        'conteudo/index'    => ['Conteúdos', 'journal-text'],
        'questao/index'     => ['Questões', 'patch-question'],
        'painel/desempenho' => ['Desempenho', 'bar-chart'],
        'simulado/novo'     => ['Simulado', 'pencil-square'],
    ];
} else {
    $links = [
        'conteudo/index'         => ['Conteúdos', 'journal-text'],
        'trilha/estudar'         => ['Trilhas', 'signpost-split'],
        'formulario/disponiveis' => ['Formulários', 'ui-checks'],
        'simulado/novo'          => ['Novo simulado', 'pencil-square'],
    ];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | <?= e($site['nome_site']) ?></title>
    <link rel="icon" href="<?= asset('img/logo.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <style>:root { --cor-principal: <?= e($site['cor_principal']) ?>; }</style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-xl navbar-dark navbar-via">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= url('home/index') ?>">
            <img src="<?= asset('img/logo.svg') ?>" alt="" width="32" height="32"> <?= e($site['nome_site']) ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Abrir menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <?php foreach ($links as $rota => [$texto, $icone]): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url($rota) ?>"><i class="bi bi-<?= $icone ?> d-xl-none d-xxl-inline"></i> <?= e($texto) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <ul class="navbar-nav">
                <?php if ($usuario === null): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url('auth/login') ?>">Entrar</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('auth/register') ?>">Criar conta</a></li>
                <?php else: ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= e($usuario['nome']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= url('simulado/historico') ?>">Meu histórico</a></li>
                            <li><a class="dropdown-item" href="<?= url('perfil/edit') ?>">Meu perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="post" action="<?= url('auth/logout') ?>">
                                    <?= csrf_field() ?>
                                    <button class="dropdown-item">Sair</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    <?php foreach ($avisos as $aviso): ?>
        <div class="alert alert-<?= e($aviso['tipo']) ?> text-break" role="status">
            <strong><?= e($aviso['titulo']) ?></strong><br>
            <?= nl2br(e($aviso['mensagem'])) ?>
        </div>
    <?php endforeach; ?>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['tipo']) ?> alert-dismissible fade show" role="alert">
            <?= e($flash['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    <?php endif; ?>

    <?= $content ?>
</main>

<footer class="text-center text-secondary small py-3 border-top">
    <?= e($site['texto_rodape']) ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
