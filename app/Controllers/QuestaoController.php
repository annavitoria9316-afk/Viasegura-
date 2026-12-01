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
}
