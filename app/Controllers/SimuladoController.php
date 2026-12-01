<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Questao;

// Simulados: aluno e instrutor podem fazer
class SimuladoController extends Controller
{
    // Escolha do tema (RF011)
    public function novo(): void
    {
        $this->requireLogin();

        $this->render('simulados/novo', [
            'title'    => 'Novo simulado',
            'contagem' => Questao::contarPorTema(),
        ]);
    }
}
