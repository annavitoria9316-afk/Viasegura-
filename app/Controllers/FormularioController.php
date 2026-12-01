<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Formulario;
use App\Validators\FormularioValidator;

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
}
