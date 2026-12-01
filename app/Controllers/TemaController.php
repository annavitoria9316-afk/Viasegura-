<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Tema;
use App\Validators\TemaValidator;

// Gerenciamento de temas (RF006): todas as rotas são só do instrutor
class TemaController extends Controller
{
    public function index(): void
    {
        $this->requireInstrutor();
        $this->render('temas/index', ['title' => 'Temas', 'temas' => Tema::allComContagem()]);
    }

    public function create(): void
    {
        $this->requireInstrutor();
        $this->render('temas/create', ['title' => 'Novo tema']);
    }

    public function store(): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();

        $dados = TemaValidator::normalizar($_POST);
        $errors = $this->validar($dados);

        if ($errors) {
            $this->render('temas/create', ['title' => 'Novo tema', 'errors' => $errors, 'old' => $dados]);
            return;
        }

        Tema::create($dados);
        $this->flash('success', 'Tema cadastrado com sucesso.');
        $this->redirect('tema/index');
    }

    // Validação do formulário + nome único (consulta o banco)
    private function validar(array $dados, ?int $id = null): array
    {
        $errors = (new TemaValidator())->validate($dados);

        if (!isset($errors['nome']) && Tema::nomeExists($dados['nome'], $id)) {
            $errors['nome'] = 'Já existe um tema com este nome.';
        }

        return $errors;
    }

    public function edit(int $id): void
    {
        $this->requireInstrutor();
        $tema = $this->buscar($id);

        $this->render('temas/edit', ['title' => 'Editar tema', 'tema' => $tema, 'old' => $tema]);
    }

    public function update(int $id): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $tema = $this->buscar($id);

        $dados = TemaValidator::normalizar($_POST);
        $errors = $this->validar($dados, $id);

        if ($errors) {
            $this->render('temas/edit', [
                'title'  => 'Editar tema',
                'tema'   => $tema,
                'errors' => $errors,
                'old'    => $dados,
            ]);
            return;
        }

        Tema::update($id, $dados);
        $this->flash('success', 'Tema atualizado com sucesso.');
        $this->redirect('tema/index');
    }

    // Busca o tema ou volta para a lista com aviso
    private function buscar(int $id): array
    {
        $tema = Tema::find($id);

        if ($tema === null) {
            $this->flash('danger', 'Tema não encontrado.');
            $this->redirect('tema/index');
        }

        return $tema;
    }

    // RN007: tema com conteúdos ou questões não pode ser excluído
    public function delete(int $id): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $this->buscar($id);

        if (Tema::temVinculos($id)) {
            $this->flash('danger', 'Este tema tem conteúdos ou questões ligados a ele e não pode ser excluído.');
        } else {
            Tema::delete($id);
            $this->flash('success', 'Tema excluído com sucesso.');
        }

        $this->redirect('tema/index');
    }
}
