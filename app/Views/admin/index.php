<?php
// Números do topo: [título, quantidade]
$numeros = [
    ['Alunos', $totais['alunos']],
    ['Conteúdos publicados', $totais['publicados']],
    ['Questões', $totais['questoes']],
    ['Simulados feitos', $totais['simulados']],
];

// Atalhos por grupo: [rota, ícone, título, descrição]
$grupos = [
    'Conteúdo de aula' => [
        ['conteudo/create?tipo=videoaula', 'play-btn', 'Nova videoaula', 'Cadastre uma aula em vídeo do YouTube.'],
        ['conteudo/create?tipo=dica', 'lightbulb', 'Nova dica', 'Escreva uma dica rápida de trânsito.'],
        ['conteudo/create?tipo=artigo', 'file-earmark-text', 'Novo artigo', 'Escreva um texto completo sobre um assunto.'],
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
?>
<h1 class="h3 mb-4">Administração</h1>

<div class="row g-3 mb-4">
    <?php foreach ($numeros as [$titulo, $quantidade]): ?>
        <div class="col-6 col-lg-3">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <p class="fs-2 fw-bold mb-0"><?= (int) $quantidade ?></p>
                    <p class="small text-secondary mb-0"><?= e($titulo) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php foreach ($grupos as $grupo => $atalhos): ?>
    <h2 class="h5 mb-3"><?= e($grupo) ?></h2>
    <div class="row g-3 mb-4">
        <?php foreach ($atalhos as [$rota, $icone, $titulo, $descricao]): ?>
            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= url($rota) ?>" class="card card-atalho h-100 text-decoration-none">
                    <div class="card-body">
                        <i class="bi bi-<?= $icone ?> fs-2 text-success"></i>
                        <h3 class="h6 mt-2"><?= e($titulo) ?></h3>
                        <p class="small mb-0 text-secondary"><?= e($descricao) ?></p>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>
