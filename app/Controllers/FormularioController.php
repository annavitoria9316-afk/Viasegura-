<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Formulario;
use App\Models\FormularioCampo;
use App\Models\FormularioResposta;
use App\Validators\FormularioValidator;
use App\Validators\RespostaFormularioValidator;

class FormularioController extends Controller
{
    // ----- Administração (só instrutor) -----

    public function index(): void
    {
        $this->requireInstrutor();
        $this->render('formularios/index', ['title' => 'Formulários', 'formularios' => Formulario::all()]);
    }

    public function create(): void
    {
        $this->requireInstrutor();
        // Começa com um campo vazio na tela
        $this->montador('formularios/create', 'Novo formulário', ['campos' => [[]]]);
    }

    public function store(): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();

        $dados = FormularioValidator::normalizar($_POST);
        $campos = FormularioValidator::normalizarCampos($_POST['campos'] ?? []);
        $errors = (new FormularioValidator())->validate($dados, $campos);

        if ($errors) {
            $this->montador('formularios/create', 'Novo formulário', [
                'campos' => $campos,
                'errors' => $errors,
                'old'    => $dados,
            ]);
            return;
        }

        Formulario::salvar($dados + ['autor_id' => $this->usuarioId()], $campos);
        $this->flash('success', 'Formulário cadastrado com sucesso.');
        $this->redirect('formulario/index');
    }

    // Tela de montar o formulário ($travado: já tem respostas, os campos não mudam)
    private function montador(string $view, string $titulo, array $dados): void
    {
        $this->render($view, $dados + ['title' => $titulo, 'travado' => false]);
    }

    public function edit(int $id): void
    {
        $this->requireInstrutor();
        $formulario = $this->buscar($id);

        $this->montador('formularios/edit', 'Editar formulário', [
            'formulario' => $formulario,
            'campos'     => FormularioCampo::doFormulario($id),
            'travado'    => Formulario::temRespostas($id),
            'old'        => $formulario,
        ]);
    }

    public function update(int $id): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $formulario = $this->buscar($id);

        $dados = FormularioValidator::normalizar($_POST);
        $campos = FormularioValidator::normalizarCampos($_POST['campos'] ?? []);
        $travado = Formulario::temRespostas($id);
        $errors = (new FormularioValidator())->validate($dados, $travado ? null : $campos);

        if ($errors) {
            $this->montador('formularios/edit', 'Editar formulário', [
                'formulario' => $formulario,
                'campos'     => $travado ? FormularioCampo::doFormulario($id) : $campos,
                'travado'    => $travado,
                'errors'     => $errors,
                'old'        => $dados,
            ]);
            return;
        }

        Formulario::salvar($dados, $campos, $id);

        // Alguém pode ter respondido enquanto o admin editava os campos
        if ($campos && Formulario::temRespostas($id)) {
            $this->flash('warning', 'Formulário atualizado, mas os campos não mudaram porque ele já tem respostas.');
        } else {
            $this->flash('success', 'Formulário atualizado com sucesso.');
        }
        $this->redirect('formulario/index');
    }

    public function delete(int $id): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $this->buscar($id);

        Formulario::delete($id);
        $this->flash('success', 'Formulário excluído com sucesso.');
        $this->redirect('formulario/index');
    }

    // Busca o formulário ou volta para a lista com aviso
    private function buscar(int $id): array
    {
        $formulario = Formulario::find($id);

        if ($formulario === null) {
            $this->flash('danger', 'Formulário não encontrado.');
            $this->redirect('formulario/index');
        }

        return $formulario;
    }

    // ----- Responder (aluno e instrutor) -----

    public function disponiveis(): void
    {
        $this->requireLogin();
        $this->render('formularios/disponiveis', [
            'title'       => 'Formulários',
            'formularios' => Formulario::ativos($this->usuarioId()),
        ]);
    }

    public function responder(int $id): void
    {
        $this->requireLogin();
        $formulario = $this->buscarAberto($id);

        $this->render('formularios/responder', [
            'title'      => $formulario['titulo'],
            'formulario' => $formulario,
            'campos'     => FormularioCampo::doFormulario($id),
            'respostas'  => [],
        ]);
    }

    // Formulário ativo que a pessoa ainda pode responder
    private function buscarAberto(int $id): array
    {
        $formulario = Formulario::find($id);

        if ($formulario === null || !$formulario['ativo']) {
            http_response_code(404);
            $this->render('errors/404', ['title' => 'Página não encontrada']);
            exit;
        }

        if ($formulario['uma_resposta'] && FormularioResposta::jaRespondeu($id, $this->usuarioId())) {
            $this->avisarRespondido();
        }

        return $formulario;
    }

    private function avisarRespondido(): void
    {
        $this->flash('warning', 'Você já respondeu este formulário.');
        $this->redirect('formulario/disponiveis');
    }

    public function enviar(int $id): void
    {
        $this->requireLogin();
        $this->checkCsrf();
        $formulario = $this->buscarAberto($id);

        $campos = FormularioCampo::doFormulario($id);
        $respostas = RespostaFormularioValidator::normalizar($campos, $_POST['respostas'] ?? []);
        $errors = (new RespostaFormularioValidator())->validate($campos, $respostas);

        if ($errors) {
            $this->render('formularios/responder', [
                'title'      => $formulario['titulo'],
                'formulario' => $formulario,
                'campos'     => $campos,
                'respostas'  => $respostas,
                'errors'     => $errors,
            ]);
            return;
        }

        if (!FormularioResposta::salvar($id, $this->usuarioId(), $respostas)) {
            $this->avisarRespondido();
        }

        $this->flash('success', 'Respostas enviadas. Obrigado por participar!');
        $this->redirect('formulario/disponiveis');
    }

    // ----- Respostas (só instrutor) -----

    public function respostas(int $id): void
    {
        $this->requireInstrutor();
        $formulario = $this->buscar($id);
        $campos = FormularioCampo::doFormulario($id);
        $respostas = FormularioResposta::doFormulario($id);

        $this->render('formularios/respostas', [
            'title'      => 'Respostas',
            'formulario' => $formulario,
            'campos'     => $campos,
            'respostas'  => array_map(fn (array $r): array => $this->formatar($campos, $r), $respostas),
            'resumo'     => $this->resumir($campos, $respostas),
        ]);
    }

    // Deixa os valores de uma resposta prontos para ler, na ordem dos campos
    private function formatar(array $campos, array $resposta): array
    {
        $resposta['celulas'] = [];

        foreach ($campos as $campo) {
            $valor = $resposta['valores'][$campo['id']] ?? '';
            $resposta['celulas'][] = match ($campo['tipo']) {
                'data'     => formatar_data($valor),
                'multipla' => str_replace(';', ', ', $valor),
                default    => $valor,
            };
        }

        return $resposta;
    }

    // Conta quantas vezes cada opção foi escolhida nos campos de seleção e sim/não
    private function resumir(array $campos, array $respostas): array
    {
        $resumo = [];

        foreach ($campos as $campo) {
            if (!in_array($campo['tipo'], ['selecao', 'sim_nao'], true)) {
                continue;
            }

            $opcoes = $campo['tipo'] === 'sim_nao' ? ['Sim', 'Não'] : $campo['lista'];
            $valores = array_map(fn (array $r): ?string => $r['valores'][$campo['id']] ?? null, $respostas);
            $total = count(array_filter($valores, fn (?string $valor): bool => $valor !== null));
            $itens = [];

            foreach ($opcoes as $opcao) {
                $quantidade = count(array_keys($valores, $opcao, true));
                $itens[] = [
                    'opcao'       => $opcao,
                    'quantidade'  => $quantidade,
                    'porcentagem' => $total > 0 ? (int) round($quantidade / $total * 100) : 0,
                ];
            }

            $resumo[] = ['rotulo' => $campo['rotulo'], 'total' => $total, 'itens' => $itens];
        }

        return $resumo;
    }

    // Baixa as respostas em CSV
    public function exportar(int $id): void
    {
        $this->requireInstrutor();
        $this->buscar($id);
        $campos = FormularioCampo::doFormulario($id);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="respostas-formulario-' . $id . '.csv"');

        $saida = fopen('php://output', 'w');
        fwrite($saida, "\xEF\xBB\xBF"); // BOM: faz o Excel ler os acentos certos
        $this->linhaCsv($saida, ['Nome', 'Data', ...array_column($campos, 'rotulo')]);

        foreach (FormularioResposta::doFormulario($id) as $resposta) {
            $resposta = $this->formatar($campos, $resposta);
            $data = formatar_data($resposta['enviado_em'], true);
            $this->linhaCsv($saida, [$resposta['nome'], $data, ...$resposta['celulas']]);
        }

        fclose($saida);
        exit;
    }

    // O Excel executa células que começam com = + - @ como fórmula; o apóstrofo evita isso
    private function linhaCsv($saida, array $celulas): void
    {
        foreach ($celulas as $i => $celula) {
            $numero = preg_match('/^-?\d+([.,]\d+)?$/D', $celula);
            $celulas[$i] = !$numero && preg_match('/^[=+\-@\t\r]/', $celula) ? "'" . $celula : $celula;
        }

        fputcsv($saida, $celulas, ';', '"', '');
    }
}
