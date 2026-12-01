<?php
// Gráfico: as 10 últimas notas, da mais antiga para a mais nova
$ultimas = array_reverse(array_slice($simulados, 0, 10));

$icone = 'clock-history';
$titulo = 'Meu histórico';
$subtitulo = 'Todos os simulados que você já fez.';
$acoes = $simulados ? '<a href="' . url('simulado/novo') . '" class="btn btn-success"><i class="bi bi-plus-lg" aria-hidden="true"></i> Novo simulado</a>' : '';
require __DIR__ . '/../partials/cabecalho.php';
?>

<?php if (!$simulados): ?>
    <div class="card-via sem-hover estado-vazio">
        <i class="bi bi-clipboard-data" aria-hidden="true"></i>
        <p>Você ainda não fez nenhum simulado.</p>
        <a href="<?= url('simulado/novo') ?>" class="btn btn-success"><i class="bi bi-play-fill" aria-hidden="true"></i> Fazer meu primeiro simulado</a>
    </div>
<?php else: ?>
    <section class="card-via sem-hover p-3 p-md-4 mb-4">
        <h2 class="h5"><i class="bi bi-bar-chart texto-destaque" aria-hidden="true"></i> <?= count($ultimas) === 1 ? 'Sua última nota' : 'Suas últimas ' . count($ultimas) . ' notas' ?></h2>
        <ul class="list-inline small mb-3">
            <li class="list-inline-item"><span class="legenda-cor resultado-bom" aria-hidden="true"></span> Aprovado</li>
            <li class="list-inline-item"><span class="legenda-cor resultado-ruim" aria-hidden="true"></span> Reprovado</li>
            <li class="list-inline-item"><span class="legenda-linha" aria-hidden="true"></span> Nota 7</li>
        </ul>
        <ol class="grafico-notas list-unstyled mb-0">
            <?php foreach ($ultimas as $s): $notaBarra = number_format((float) $s['nota'], 1, ',', ''); ?>
                <li>
                    <a href="<?= url('simulado/resultado/' . $s['id']) ?>" class="coluna-nota <?= $s['aprovado'] ? 'resultado-bom' : 'resultado-ruim' ?>"
                       data-bs-toggle="tooltip" title="<?= e($s['tema'] ?? 'Todos os temas') ?>"
                       aria-label="Nota <?= $notaBarra ?> em <?= formatar_data($s['feito_em']) ?>, <?= e($s['tema'] ?? 'Todos os temas') ?>">
                        <span class="area-barra">
                            <span class="barra-nota" style="height: <?= round((float) $s['nota'] * 10, 1) ?>%"><span class="valor-nota"><?= $notaBarra ?></span></span>
                        </span>
                        <span class="data-nota"><?= date('d/m', strtotime($s['feito_em'])) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>

    <div class="card-via sem-hover tabela-via">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th class="d-none d-md-table-cell">Data</th>
                    <th>Tema</th>
                    <th class="d-none d-md-table-cell">Acertos</th>
                    <th>Nota</th>
                    <th class="d-none d-sm-table-cell">Situação</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($simulados as $s):
                    $tema = $s['tema'] ?? 'Todos os temas';
                    $data = formatar_data($s['feito_em'], true);
                ?>
                    <tr>
                        <td class="text-nowrap d-none d-md-table-cell"><?= $data ?></td>
                        <td>
                            <span class="badge badge-tema text-wrap text-start"><i class="bi bi-<?= $s['tema'] === null ? 'shuffle' : icone_tema($tema) ?>" aria-hidden="true"></i> <?= e($tema) ?></span>
                            <span class="d-block d-md-none small text-secondary"><?= $data ?></span>
                        </td>
                        <td class="d-none d-md-table-cell"><?= (int) $s['acertos'] ?> de <?= (int) $s['total_questoes'] ?></td>
                        <td>
                            <span class="fw-bold"><?= number_format((float) $s['nota'], 2, ',', '') ?></span>
                            <span class="d-block d-sm-none small"><?= $s['aprovado'] ? 'Aprovado' : 'Reprovado' ?></span>
                        </td>
                        <td class="d-none d-sm-table-cell"><span class="badge text-bg-<?= $s['aprovado'] ? 'success' : 'danger' ?>"><i class="bi bi-<?= $s['aprovado'] ? 'check-circle' : 'x-circle' ?>" aria-hidden="true"></i> <?= $s['aprovado'] ? 'Aprovado' : 'Reprovado' ?></span></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('simulado/resultado/' . $s['id']) ?>" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" title="Ver correção" aria-label="Ver correção do simulado de <?= $data ?>"><i class="bi bi-eye" aria-hidden="true"></i></a>
                            <form method="post" action="<?= url('simulado/delete/' . $s['id']) ?>" class="d-inline" data-confirm="Excluir este simulado do seu histórico?"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Excluir" aria-label="Excluir simulado de <?= $data ?>"><i class="bi bi-trash" aria-hidden="true"></i></button></form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
