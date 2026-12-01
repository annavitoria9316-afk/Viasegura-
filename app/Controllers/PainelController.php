<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Painel;

// Telas de acompanhamento, só do instrutor
class PainelController extends Controller
{
    // Painel inicial (RF015)
    public function index(): void
    {
        $this->requireInstrutor();

        $this->render('painel/index', [
            'title'     => 'Painel',
            'totais'    => Painel::totais(),
            'simulados' => Painel::ultimosSimulados(),
        ]);
    }

    // Desempenho dos alunos (RF014)
    public function desempenho(): void
    {
        $this->requireInstrutor();

        $this->render('painel/desempenho', [
            'title'  => 'Desempenho',
            'alunos' => Painel::desempenhoPorAluno(),
            'temas'  => Painel::desempenhoPorTema(),
        ]);
    }
}
