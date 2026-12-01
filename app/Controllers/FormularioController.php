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
}
