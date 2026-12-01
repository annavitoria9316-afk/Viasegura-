<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Questao;
use App\Models\Tema;
use App\Validators\QuestaoValidator;

// Cadastro de questões (RF010): todas as rotas são só do instrutor
class QuestaoController extends Controller
{
    // Lista com filtro por tema: ?tema=1
    public function index(): void
    {
        $this->requireInstrutor();

        $tema = $_GET['tema'] ?? '';
        $temaId = is_string($tema) && ctype_digit($tema) ? (int) $tema : null;

        $this->render('questoes/index', [
            'title'    => 'Questões',
            'questoes' => Questao::all($temaId),
            'temas'    => Tema::all(),
            'temaId'   => $temaId,
        ]);
    }

    public function create(): void
    {
        $this->requireInstrutor();
        $this->render('questoes/create', ['title' => 'Nova questão', 'temas' => Tema::all()]);
    }

    public function store(): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();

        $dados = QuestaoValidator::normalizar($_POST);
        $errors = $this->validar($dados);

        if ($errors) {
            $this->render('questoes/create', [
                'title'  => 'Nova questão',
                'temas'  => Tema::all(),
                'errors' => $errors,
                'old'    => $dados,
            ]);
            return;
        }

        Questao::create($dados);
        $this->flash('success', 'Questão cadastrada com sucesso.');
        $this->redirect('questao/index');
    }

    // Validação dos campos + confere se o tema existe no banco
    private function validar(array $dados): array
    {
        $errors = QuestaoValidator::validate($dados);

        if (!isset($errors['tema_id']) && Tema::find((int) $dados['tema_id']) === null) {
            $errors['tema_id'] = 'O tema escolhido não existe.';
        }

        return $errors;
    }

    public function edit(int $id): void
    {
        $this->requireInstrutor();
        $questao = $this->buscar($id);

        $this->render('questoes/edit', [
            'title'   => 'Editar questão',
            'questao' => $questao,
            'temas'   => Tema::all(),
            'old'     => $questao,
        ]);
    }

    public function update(int $id): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $questao = $this->buscar($id);

        $dados = QuestaoValidator::normalizar($_POST);
        $errors = $this->validar($dados);

        if ($errors) {
            $this->render('questoes/edit', [
                'title'   => 'Editar questão',
                'questao' => $questao,
                'temas'   => Tema::all(),
                'errors'  => $errors,
                'old'     => $dados,
            ]);
            return;
        }

        Questao::update($id, $dados);
        $this->flash('success', 'Questão atualizada com sucesso.');
        $this->redirect('questao/index');
    }

    // Busca a questão ou volta para a lista com aviso
    private function buscar(int $id): array
    {
        $questao = Questao::find($id);

        if ($questao === null) {
            $this->flash('danger', 'Questão não encontrada.');
            $this->redirect('questao/index');
        }

        return $questao;
    }

    public function delete(int $id): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $this->buscar($id);

        Questao::delete($id);
        $this->flash('success', 'Questão excluída com sucesso.');
        $this->redirect('questao/index');
    }
}
