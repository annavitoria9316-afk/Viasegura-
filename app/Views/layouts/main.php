<?php
// A página 404 do index.php não passa pelo render(), por isso os valores são buscados aqui
$site ??= App\Models\Configuracao::todas();
$avisos ??= App\Models\Aviso::ativosPara(usuario_logado()['perfil'] ?? null);

$usuario = usuario_logado();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']); // a mensagem aparece uma vez só

// Menu conforme o perfil. Item direto: [rota, texto, ícone]. Grupo: [texto, ícone, [itens]]
if ($usuario === null) {
    $menu = [['home/index', 'Início', 'house']];
} elseif (is_instrutor()) {
    $menu = [
        ['admin/index', 'Administração', 'gear'],
        ['painel/index', 'Painel', 'speedometer2'],
        ['Conteúdo', 'journal-text', [
            ['tema/index', 'Temas', 'tags'],
            ['conteudo/index', 'Conteúdos', 'journal-text'],
            ['trilha/index', 'Trilhas', 'signpost-split'],
        ]],
        ['Avaliação', 'clipboard-check', [
            ['questao/index', 'Questões', 'patch-question'],
            ['painel/desempenho', 'Desempenho', 'bar-chart'],
            ['simulado/novo', 'Simulado', 'pencil-square'],
        ]],
        ['Gestão', 'briefcase', [
            ['usuario/index', 'Usuários', 'people'],
            ['formulario/index', 'Formulários', 'ui-checks'],
            ['aviso/index', 'Avisos', 'megaphone'],
            ['config/edit', 'Configurações', 'sliders'],
        ]],
    ];
} else {
    $menu = [
        ['home/index', 'Início', 'house'],
        ['conteudo/index', 'Conteúdos', 'journal-text'],
        ['trilha/estudar', 'Trilhas', 'signpost-split'],
        ['formulario/disponiveis', 'Formulários', 'ui-checks'],
        ['simulado/novo', 'Novo simulado', 'pencil-square'],
    ];
}

// Links rápidos do rodapé: [rota, texto, ícone]
$rapidos = $usuario === null
    ? [['home/index', 'Início', 'house'], ['auth/login', 'Entrar', 'box-arrow-in-right'], ['auth/register', 'Criar conta', 'person-plus']]
    : [['home/index', 'Início', 'house'], ['conteudo/index', 'Conteúdos', 'journal-text'], ['simulado/novo', 'Simulado', 'pencil-square'], ['perfil/edit', 'Meu perfil', 'person']];

$ativo = fn (string $rota): string => menu_ativo($rota) ? ' active" aria-current="page' : '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | <?= e($site['nome_site']) ?></title>
    <script>
        // Aplica o tema salvo antes de desenhar a página, para não piscar
        try {
            if (localStorage.getItem('tema') === 'dark') {
                document.documentElement.setAttribute('data-bs-theme', 'dark');
            }
        } catch (erro) { /* navegador sem localStorage: fica no modo claro */ }
    </script>
    <link rel="icon" href="<?= asset('img/logo.svg') ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/paginas.css') ?>">
    <style>:root { --cor-principal: <?= e($site['cor_principal']) ?>; }</style>
</head>
<body class="d-flex flex-column min-vh-100">

<a href="#conteudo" class="pular-conteudo">Pular para o conteúdo</a>

<nav class="navbar navbar-expand-xl navbar-dark navbar-via" aria-label="Menu principal">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= url('home/index') ?>">
            <img src="<?= asset('img/logo.svg') ?>" alt="" width="32" height="32"> <?= e($site['nome_site']) ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Abrir menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <?php foreach ($menu as $item): ?>
                    <?php if (is_array($item[2])): [$texto, $icone, $itens] = $item;
                        $aberto = (bool) array_filter($itens, fn (array $i): bool => menu_ativo($i[0]));
                    ?>
                        <li class="nav-item dropdown">
                            <button type="button" class="nav-link dropdown-toggle<?= $aberto ? ' active' : '' ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-<?= $icone ?>" aria-hidden="true"></i> <?= e($texto) ?>
                            </button>
                            <ul class="dropdown-menu">
                                <?php foreach ($itens as [$rota, $textoItem, $iconeItem]): ?>
                                    <li><a class="dropdown-item<?= $ativo($rota) ?>" href="<?= url($rota) ?>"><i class="bi bi-<?= $iconeItem ?>" aria-hidden="true"></i> <?= e($textoItem) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    <?php else: [$rota, $texto, $icone] = $item; ?>
                        <li class="nav-item">
                            <a class="nav-link<?= $ativo($rota) ?>" href="<?= url($rota) ?>"><i class="bi bi-<?= $icone ?>" aria-hidden="true"></i> <?= e($texto) ?></a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>

            <ul class="navbar-nav align-items-xl-center">
                <li class="nav-item">
                    <button type="button" class="nav-link" id="botao-tema" aria-label="Mudar para o modo escuro">
                        <i class="bi bi-moon-stars-fill" aria-hidden="true"></i> <span class="d-xl-none">Modo claro/escuro</span>
                    </button>
                </li>
                <?php if ($usuario === null): ?>
                    <li class="nav-item"><a class="nav-link<?= rota_atual() === 'auth/login' ? ' active" aria-current="page' : '' ?>" href="<?= url('auth/login') ?>"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar</a></li>
                    <li class="nav-item"><a class="nav-link<?= rota_atual() === 'auth/register' ? ' active" aria-current="page' : '' ?>" href="<?= url('auth/register') ?>"><i class="bi bi-person-plus" aria-hidden="true"></i> Criar conta</a></li>
                <?php else: ?>
                    <li class="nav-item dropdown">
                        <button type="button" class="nav-link dropdown-toggle d-flex align-items-center gap-2 menu-usuario" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="avatar" aria-hidden="true"><?= e(iniciais($usuario['nome'])) ?></span>
                            <span class="text-truncate"><?= e($usuario['nome']) ?></span>
                            <span class="badge text-bg-warning"><?= is_instrutor() ? 'Instrutor' : 'Aluno' ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item<?= $ativo('perfil/edit') ?>" href="<?= url('perfil/edit') ?>"><i class="bi bi-person" aria-hidden="true"></i> Meu perfil</a></li>
                            <li><a class="dropdown-item<?= $ativo('simulado/historico') ?>" href="<?= url('simulado/historico') ?>"><i class="bi bi-clock-history" aria-hidden="true"></i> Meu histórico</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="post" action="<?= url('auth/logout') ?>">
                                    <?= csrf_field() ?>
                                    <button class="dropdown-item"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sair</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div class="faixa-pista" aria-hidden="true"></div>

<main class="container py-4 flex-grow-1" id="conteudo" tabindex="-1">
    <?php foreach ($avisos as $aviso): ?>
        <div class="alert alert-<?= e($aviso['tipo']) ?> d-flex gap-3 rounded-4 text-break" role="status">
            <i class="bi bi-<?= icone_aviso($aviso['tipo']) ?> fs-4 lh-1" aria-hidden="true"></i>
            <div>
                <strong><?= e($aviso['titulo']) ?></strong><br>
                <?= nl2br(e($aviso['mensagem'])) ?>
            </div>
        </div>
    <?php endforeach; ?>

    <?= $content ?>
</main>

<footer class="rodape-via">
    <div class="faixa-pista" aria-hidden="true"></div>
    <div class="container py-4">
        <div class="row g-4">
            <div class="col-md-5">
                <p class="h5 text-break"><img src="<?= asset('img/logo.svg') ?>" alt="" width="32" height="32"> <?= e($site['nome_site']) ?></p>
                <p class="mb-0">Educação para o trânsito: aprenda o Código de Trânsito Brasileiro e ajude a construir vias mais seguras.</p>
            </div>
            <nav class="col-6 col-md-3" aria-label="Links rápidos">
                <p class="fw-bold mb-2">Links rápidos</p>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($rapidos as [$rota, $texto, $icone]): ?>
                        <li class="mb-1"><a href="<?= url($rota) ?>"><i class="bi bi-<?= $icone ?>" aria-hidden="true"></i> <?= e($texto) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <div class="col-6 col-md-4">
                <p class="fw-bold mb-2">Sobre o projeto</p>
                <p class="mb-0">Projeto da disciplina Programação de Sistemas Web I — IF Baiano, Campus Guanambi</p>
            </div>
        </div>
        <?php if ($site['texto_rodape'] !== ''): ?>
            <p class="rodape-texto small text-center text-break mb-0 mt-4 pt-3"><?= e($site['texto_rodape']) ?></p>
        <?php endif; ?>
    </div>
</footer>

<button type="button" id="voltar-topo" class="voltar-topo" aria-label="Voltar ao topo"><i class="bi bi-arrow-up" aria-hidden="true"></i></button>

<?php if ($flash): ?>
    <div class="toast-container position-fixed end-0 p-3 toasts-via">
        <div class="toast show text-bg-<?= e($flash['tipo']) ?> border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
            <div class="d-flex align-items-center">
                <div class="toast-body d-flex gap-2 fw-semibold">
                    <i class="bi bi-<?= icone_aviso($flash['tipo']) ?>" aria-hidden="true"></i> <span><?= e($flash['msg']) ?></span>
                </div>
                <button type="button" class="btn-close<?= in_array($flash['tipo'], ['success', 'danger'], true) ? ' btn-close-white' : '' ?> me-3 ms-auto" data-bs-dismiss="toast" aria-label="Fechar"></button>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="modal fade" id="modal-confirmar" tabindex="-1" aria-labelledby="modal-confirmar-titulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-body text-center p-4">
                <span class="icone-redondo icone-perigo mb-3"><i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i></span>
                <h2 class="h5" id="modal-confirmar-titulo">Tem certeza?</h2>
                <p class="text-secondary text-break" data-mensagem></p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" data-confirmar>Confirmar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
<script src="<?= asset('js/paginas.js') ?>"></script>
</body>
</html>
