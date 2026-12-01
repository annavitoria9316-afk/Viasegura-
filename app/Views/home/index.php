<?php
$usuario = usuario_logado();

// Cards de atalho conforme o perfil: [rota, ícone, título, descrição]
$cards = [
    ['conteudo/index', 'journal-text', 'Conteúdos', 'Videoaulas, dicas e artigos sobre o CTB.'],
    ['simulado/novo', 'pencil-square', 'Simulado', 'Teste seus conhecimentos em 10 questões.'],
    ['simulado/historico', 'clock-history', 'Meu histórico', 'Veja suas notas anteriores.'],
];
if (is_instrutor()) {
    $cards = array_merge([
        ['painel/index', 'speedometer2', 'Painel', 'Visão geral do sistema.'],
        ['usuario/index', 'people', 'Usuários', 'Cadastre e gerencie usuários.'],
        ['tema/index', 'tags', 'Temas', 'Organize os temas de estudo.'],
        ['questao/index', 'patch-question', 'Questões', 'Gerencie o banco de questões.'],
        ['painel/desempenho', 'bar-chart', 'Desempenho', 'Acompanhe os resultados dos alunos.'],
    ], $cards);
}
?>

<?php if ($usuario === null): ?>
    <section class="hero-via rounded-4 p-4 p-md-5 mb-4">
        <h1 class="display-5 fw-bold">Aprenda o trânsito na prática</h1>
        <p class="lead">O Via Segura+ ensina o Código de Trânsito Brasileiro com conteúdos por tema e simulados com correção automática.</p>
        <a href="<?= url('auth/register') ?>" class="btn btn-warning btn-lg me-2 mb-2">Criar conta</a>
        <a href="<?= url('auth/login') ?>" class="btn btn-outline-light btn-lg mb-2">Entrar</a>
    </section>

    <div class="row g-3">
        <div class="col-md-4"><div class="card h-100"><div class="card-body">
            <i class="bi bi-journal-text fs-2 text-success"></i>
            <h2 class="h5 mt-2">Estude por tema</h2>
            <p class="mb-0 text-secondary">Sinalização, infrações, direção defensiva e primeiros socorros.</p>
        </div></div></div>
        <div class="col-md-4"><div class="card h-100"><div class="card-body">
            <i class="bi bi-pencil-square fs-2 text-success"></i>
            <h2 class="h5 mt-2">Faça simulados</h2>
            <p class="mb-0 text-secondary">Dez questões com correção na hora e explicação.</p>
        </div></div></div>
        <div class="col-md-4"><div class="card h-100"><div class="card-body">
            <i class="bi bi-graph-up fs-2 text-success"></i>
            <h2 class="h5 mt-2">Acompanhe sua evolução</h2>
            <p class="mb-0 text-secondary">Consulte o histórico com todas as suas notas.</p>
        </div></div></div>
    </div>
<?php else: ?>
    <h1 class="h3 mb-4">Olá, <?= e($usuario['nome']) ?>!</h1>

    <div class="row g-3">
        <?php foreach ($cards as [$rota, $icone, $titulo, $descricao]): ?>
            <div class="col-sm-6 col-lg-4">
                <a href="<?= url($rota) ?>" class="card card-atalho h-100 text-decoration-none">
                    <div class="card-body">
                        <i class="bi bi-<?= $icone ?> fs-2 text-success"></i>
                        <h2 class="h5 mt-2"><?= e($titulo) ?></h2>
                        <p class="mb-0 text-secondary"><?= e($descricao) ?></p>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
