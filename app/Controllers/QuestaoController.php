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
}
