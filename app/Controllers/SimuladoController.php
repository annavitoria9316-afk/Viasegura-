<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Questao;
use App\Models\Tema;

// Simulados: aluno e instrutor podem fazer
class SimuladoController extends Controller
{
    private const TOTAL_QUESTOES = 10;

    // Escolha do tema (RF011)
    public function novo(): void
    {
        $this->requireLogin();

        $this->render('simulados/novo', [
            'title'    => 'Novo simulado',
            'contagem' => Questao::contarPorTema(),
        ]);
    }

    // Sorteia as questões e guarda os ids na sessão (RF011)
    public function gerar(): void
    {
        $this->requireLogin();
        $this->checkCsrf();

        $tema = $_POST['tema_id'] ?? '';
        // Vazio = todos os temas
        $temaValido = is_string($tema)
            && ($tema === '' || (ctype_digit($tema) && Tema::find((int) $tema) !== null));

        if (!$temaValido) {
            $this->flash('warning', 'Escolha um tema válido.');
            $this->redirect('simulado/novo');
        }
        $temaId = $tema === '' ? null : (int) $tema;

        // RN009
        if (Questao::contar($temaId) < self::TOTAL_QUESTOES) {
            $this->flash('warning', 'Este tema ainda não tem 10 questões. Escolha outro tema.');
            $this->redirect('simulado/novo');
        }

        $questoes = Questao::sortear($temaId, self::TOTAL_QUESTOES);
        $_SESSION['simulado_atual'] = [
            'tema_id'  => $temaId,
            'questoes' => array_map('intval', array_column($questoes, 'id')),
        ];

        $this->render('simulados/responder', ['title' => 'Simulado', 'questoes' => $questoes]);
    }
}
