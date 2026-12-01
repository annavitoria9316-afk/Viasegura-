<?php
// Números do topo: [título, quantidade, ícone, cor]
$numeros = [
    ['Alunos', $totais['alunos'], 'mortarboard', ''],
    ['Conteúdos publicados', $totais['publicados'], 'journal-text', 'icone-azul'],
    ['Questões', $totais['questoes'], 'patch-question', 'icone-roxo'],
    ['Simulados feitos', $totais['simulados'], 'pencil-square', 'icone-laranja'],
];

// Atalhos por grupo: [rota, ícone, título, descrição]
$grupos = [
    'Conteúdo de aula' => [
        ['conteudo/create?tipo=videoaula', icone_tipo('videoaula'), 'Nova videoaula', 'Cadastre uma aula em vídeo do YouTube.'],
        ['conteudo/create?tipo=dica', icone_tipo('dica'), 'Nova dica', 'Escreva uma dica rápida de trânsito.'],
        ['conteudo/create?tipo=artigo', icone_tipo('artigo'), 'Novo artigo', 'Escreva um texto completo sobre um assunto.'],
        ['tema/index', 'tags', 'Temas', 'Organize os temas de estudo.'],
        ['trilha/index', 'signpost-split', 'Trilhas de aulas', 'Monte sequências de aulas para os alunos.'],
        ['trilha/create', 'plus-lg', 'Nova trilha', 'Crie uma trilha e escolha as aulas.'],
    ],
    'Avaliação' => [
        ['questao/index', 'patch-question', 'Questões', 'Gerencie o banco de questões.'],
        ['questao/create', 'plus-circle', 'Nova questão', 'Cadastre uma questão para os simulados.'],
        ['painel/desempenho', 'bar-chart', 'Desempenho', 'Acompanhe os resultados dos alunos.'],
    ],
    'Comunicação' => [
        ['formulario/index', 'ui-checks', 'Formulários', 'Veja os formulários e as respostas.'],
        ['formulario/create', 'plus-square', 'Novo formulário', 'Monte um formulário com os campos que quiser.'],
        ['aviso/index', 'megaphone', 'Avisos', 'Publique comunicados no topo das páginas.'],
    ],
    'Sistema' => [
        ['usuario/index', 'people', 'Usuários', 'Cadastre e gerencie usuários.'],
        ['config/edit', 'sliders', 'Configurações do site', 'Mude o nome, os textos e a cor do site.'],
    ],
];

// Ícone e cor de cada grupo
$estilos = [
    'Conteúdo de aula' => ['journal-text', ''],
    'Avaliação'        => ['clipboard-check', 'icone-roxo'],
    'Comunicação'      => ['megaphone', 'icone-laranja'],
    'Sistema'          => ['gear', 'icone-azul'],
];

$icone = 'gear';
$titulo = 'Administração';
$subtitulo = 'Tudo o que você precisa para cuidar do site.';
require __DIR__ . '/../partials/cabecalho.php';
?>

<div class="row g-3 mb-5">
    <?php foreach ($numeros as [$titulo, $quantidade, $icone, $cor]): ?>
        <div class="col-6 col-lg-3">
            <div class="card card-via sem-hover h-100 text-center">
                <div class="card-body">
                    <span class="icone-redondo <?= $cor ?>"><i class="bi bi-<?= $icone ?>" aria-hidden="true"></i></span>
                    <p class="numero-destaque mb-0"><?= (int) $quantidade ?></p>
                    <p class="small text-secondary mb-0"><?= e($titulo) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php foreach ($grupos as $grupo => $atalhos): [$iconeGrupo, $cor] = $estilos[$grupo]; ?>
    <section class="mb-5 revelar">
        <h2 class="h5 mb-3"><i class="bi bi-<?= $iconeGrupo ?>" aria-hidden="true"></i> <?= e($grupo) ?></h2>
        <div class="row g-3">
            <?php foreach ($atalhos as [$rota, $icone, $titulo, $descricao]): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="<?= url($rota) ?>" class="card card-via h-100 text-decoration-none">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <span class="icone-redondo <?= $cor ?>"><i class="bi bi-<?= $icone ?>" aria-hidden="true"></i></span>
                            <div class="cabecalho-texto">
                                <h3 class="h6 mb-1"><?= e($titulo) ?></h3>
                                <p class="small mb-0 text-secondary"><?= e($descricao) ?></p>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endforeach; ?>
