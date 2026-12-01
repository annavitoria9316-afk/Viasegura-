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

<?php if ($usuario === null):
    // Contadores: [número, texto, ícone, cor]
    $contadores = [
        [$numeros['videoaulas'], 'videoaulas', icone_tipo('videoaula'), ''],
        [$numeros['artigos'], 'artigos', icone_tipo('artigo'), 'icone-azul'],
        [$numeros['questoes'], 'questões', 'patch-question', 'icone-roxo'],
        [$numeros['temas'], 'temas', 'tags', 'icone-laranja'],
    ];

    // Passos: [ícone, título, descrição]
    $passos = [
        ['journal-text', 'Estude por tema', 'Veja videoaulas, dicas e artigos curtos, separados por assunto.'],
        ['pencil-square', 'Faça simulados de 10 questões', 'As questões são sorteadas e a correção sai na hora, com explicação.'],
        ['graph-up-arrow', 'Acompanhe sua evolução', 'Confira suas notas no histórico e descubra o que precisa revisar.'],
    ];

    // Recursos: [ícone, cor, título, descrição]
    $recursos = [
        ['signpost-split', '', 'Trilhas de aulas', 'Aulas em ordem, para começar do zero e marcar o que já concluiu.'],
        [icone_tipo('videoaula'), 'icone-perigo', 'Videoaulas de canais confiáveis', 'Vídeos escolhidos do YouTube para entender cada assunto.'],
        ['patch-check', 'icone-azul', 'Simulados com explicação', 'Depois de responder, veja o porquê de cada resposta correta.'],
        ['clock-history', 'icone-roxo', 'Histórico de notas', 'Todos os seus simulados guardados, com nota e situação.'],
        ['ui-checks', 'icone-laranja', 'Formulários', 'Responda pesquisas e inscrições sem sair do site.'],
    ];

    // Perguntas frequentes: [pergunta, resposta]
    $perguntas = [
        ['É grátis?', 'Sim. O site é gratuito: você não paga nada para estudar nem para fazer os simulados.'],
        ['Preciso de cadastro?', 'Sim. Com a sua conta, o sistema guarda as notas e as aulas que você já concluiu. O cadastro leva poucos minutos.'],
        ['Como funciona o simulado?', 'Você escolhe um tema, ou todos juntos, e responde 10 questões sorteadas. Cada questão vale 1 ponto e, com nota 7 ou mais, você é aprovado. Questão em branco conta como erro.'],
        ['O conteúdo segue a lei atual?', 'Os conteúdos são baseados no Código de Trânsito Brasileiro (Lei nº 9.503/1997). Como a lei pode mudar, confira também o texto oficial antes da sua prova.'],
    ];
?>
    <section class="hero-via hero-inicio rounded-4 overflow-hidden mb-5">
        <div class="row g-4 align-items-center p-4 p-md-5">
            <div class="col-lg-7">
                <h1 class="display-5 fw-bold text-break"><?= e($site['titulo_home']) ?></h1>
                <p class="lead text-break"><?= nl2br(e($site['texto_home'])) ?></p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= url('auth/register') ?>" class="btn btn-warning btn-lg fw-bold"><i class="bi bi-person-plus" aria-hidden="true"></i> Criar conta grátis</a>
                    <a href="<?= url('auth/login') ?>" class="btn btn-outline-light btn-lg"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar</a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <svg class="ilustracao-via" viewBox="0 0 360 300" role="img" aria-label="Semáforo e placa de parada obrigatória ao lado de uma pista">
                    <ellipse cx="180" cy="268" rx="170" ry="26" fill="#000" opacity="0.15"/>
                    <path d="M130 70h30l130 215H20z" fill="#2b2f36"/>
                    <path d="M145 80v190" stroke="#ffc72c" stroke-width="7" stroke-dasharray="28 20" fill="none"/>
                    <path d="M128 75 26 282M162 75l122 207" stroke="#fff" stroke-width="3" opacity="0.7" fill="none"/>
                    <rect x="52" y="120" width="8" height="140" rx="3" fill="#8b929b"/>
                    <path d="M39 56h34l24 24v34l-24 24H39l-24-24V80z" fill="#c82333" stroke="#fff" stroke-width="5"/>
                    <text x="56" y="105" text-anchor="middle" fill="#fff" font-size="24" font-weight="800">PARE</text>
                    <rect x="275" y="180" width="14" height="95" rx="3" fill="#8b929b"/>
                    <rect x="236" y="14" width="92" height="196" rx="24" fill="#2b2f36" stroke="#8b929b" stroke-width="4"/>
                    <circle class="luz luz-vermelha" cx="282" cy="56" r="24"/>
                    <circle class="luz luz-amarela" cx="282" cy="112" r="24"/>
                    <circle class="luz luz-verde" cx="282" cy="168" r="24"/>
                </svg>
            </div>
        </div>
        <div class="faixa-pista" aria-hidden="true"></div>
    </section>

    <section class="row g-3 mb-5" aria-label="O site em números">
        <?php foreach ($contadores as [$numero, $texto, $icone, $cor]): ?>
            <div class="col-6 col-lg-3 revelar">
                <div class="card-via sem-hover h-100 p-3 text-center">
                    <span class="icone-redondo <?= $cor ?>"><i class="bi bi-<?= $icone ?>" aria-hidden="true"></i></span>
                    <p class="numero-destaque mb-0" data-contar="<?= (int) $numero ?>"><?= (int) $numero ?></p>
                    <p class="text-secondary mb-0"><?= e($texto) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="mb-5">
        <h2 class="titulo-secao">Como funciona</h2>
        <ol class="row g-3 list-unstyled mb-0">
            <?php foreach ($passos as $i => [$icone, $titulo, $descricao]): ?>
                <li class="col-md-4 revelar">
                    <div class="card-via sem-hover cartao-passo h-100 p-4 text-center">
                        <span class="numero-passo" aria-hidden="true"><?= $i + 1 ?></span>
                        <span class="icone-redondo"><i class="bi bi-<?= $icone ?>" aria-hidden="true"></i></span>
                        <h3 class="h5 mt-3"><?= e($titulo) ?></h3>
                        <p class="text-secondary mb-0"><?= e($descricao) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>

    <?php if ($temas): ?>
        <section class="mb-5">
            <h2 class="titulo-secao">O que você vai aprender</h2>
            <div class="row g-3">
                <?php foreach ($temas as $t): ?>
                    <div class="col-md-6 revelar">
                        <a href="<?= url('conteudo/index?tema=' . $t['id']) ?>" class="card-via d-flex gap-3 h-100 p-4 text-reset text-decoration-none">
                            <span class="icone-redondo icone-grande"><i class="bi bi-<?= icone_tema($t['nome']) ?>" aria-hidden="true"></i></span>
                            <span class="cabecalho-texto">
                                <span class="d-block h5 text-break"><?= e($t['nome']) ?></span>
                                <span class="d-block text-secondary text-break mb-2"><?= e($t['descricao']) ?></span>
                                <span class="badge badge-tema"><i class="bi bi-collection" aria-hidden="true"></i> <?= (int) $t['total'] ?> <?= (int) $t['total'] === 1 ? 'conteúdo' : 'conteúdos' ?></span>
                            </span>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="mb-5">
        <h2 class="titulo-secao">Recursos para você</h2>
        <div class="row g-3 justify-content-center">
            <?php foreach ($recursos as [$icone, $cor, $titulo, $descricao]): ?>
                <div class="col-md-6 col-lg-4 revelar">
                    <div class="card-via sem-hover h-100 p-4">
                        <span class="icone-redondo <?= $cor ?>"><i class="bi bi-<?= $icone ?>" aria-hidden="true"></i></span>
                        <h3 class="h5 mt-3"><?= e($titulo) ?></h3>
                        <p class="text-secondary mb-0"><?= e($descricao) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="mb-5 revelar">
        <h2 class="titulo-secao">Sobre o projeto</h2>
        <div class="card-via sem-hover p-4 p-md-5">
            <div class="row g-4">
                <div class="col-md-4">
                    <h3 class="h5"><i class="bi bi-info-circle texto-destaque" aria-hidden="true"></i> O que é</h3>
                    <p class="mb-0 text-break">O <?= e($site['nome_site']) ?> é uma plataforma gratuita para estudar o Código de Trânsito Brasileiro (Lei nº 9.503/1997) e se preparar para a prova teórica do Detran.</p>
                </div>
                <div class="col-md-4">
                    <h3 class="h5"><i class="bi bi-heart texto-destaque" aria-hidden="true"></i> Por que existe</h3>
                    <p class="mb-0">Porque educação salva vidas: quem conhece as regras dirige melhor, respeita o outro e ajuda a construir um trânsito mais seguro.</p>
                </div>
                <div class="col-md-4">
                    <h3 class="h5"><i class="bi bi-mortarboard texto-destaque" aria-hidden="true"></i> Quem fez</h3>
                    <p class="mb-0">É um projeto de alunos do IF Baiano, Campus Guanambi, na disciplina Programação de Sistemas Web I.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-5 revelar">
        <h2 class="titulo-secao">Perguntas frequentes</h2>
        <div class="accordion faq-via" id="perguntas">
            <?php foreach ($perguntas as $i => [$pergunta, $resposta]): ?>
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button fw-bold<?= $i ? ' collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#resposta-<?= $i ?>" aria-expanded="<?= $i ? 'false' : 'true' ?>" aria-controls="resposta-<?= $i ?>"><?= e($pergunta) ?></button>
                    </h3>
                    <div id="resposta-<?= $i ?>" class="accordion-collapse collapse<?= $i ? '' : ' show' ?>" data-bs-parent="#perguntas">
                        <div class="accordion-body"><?= e($resposta) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="hero-via rounded-4 overflow-hidden text-center revelar">
        <div class="faixa-pista" aria-hidden="true"></div>
        <div class="p-4 p-md-5">
            <h2>Pronto para começar?</h2>
            <p class="lead">Crie sua conta grátis e faça hoje mesmo o seu primeiro simulado.</p>
            <a href="<?= url('auth/register') ?>" class="btn btn-warning btn-lg fw-bold"><i class="bi bi-person-plus" aria-hidden="true"></i> Criar conta grátis</a>
        </div>
    </section>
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
