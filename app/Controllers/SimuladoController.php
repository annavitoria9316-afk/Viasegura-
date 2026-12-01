<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Questao;
use App\Models\RespostaSimulado;
use App\Models\Simulado;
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

    // Corrige o simulado que está na sessão e grava o resultado (RF012)
    public function corrigir(): void
    {
        $this->requireLogin();
        $this->checkCsrf();

        $simulado = $_SESSION['simulado_atual'] ?? null;
        $questoes = Questao::findMany($simulado['questoes'] ?? []);

        if (!$questoes) {
            $this->flash('warning', 'Nenhum simulado em andamento. Comece um novo.');
            $this->redirect('simulado/novo');
        }

        $enviadas = is_array($_POST['respostas'] ?? null) ? $_POST['respostas'] : [];
        $respostas = [];

        // Percorre só as questões da sessão: ids a mais no formulário são ignorados
        foreach ($questoes as $questao) {
            $marcada = $enviadas[$questao['id']] ?? null;
            if (!in_array($marcada, ['A', 'B', 'C', 'D'], true)) {
                $marcada = null; // em branco conta como erro (RN010)
            }

            $respostas[] = [
                'questao_id'       => (int) $questao['id'],
                'resposta_marcada' => $marcada,
                'acertou'          => $marcada === $questao['correta'],
            ];
        }

        $id = Simulado::salvar($this->usuarioId(), $simulado['tema_id'], $respostas);
        unset($_SESSION['simulado_atual']);

        $this->redirect('simulado/resultado/' . $id);
    }

    // Nota, situação e correção comentada
    public function resultado(int $id): void
    {
        $this->requireLogin();

        $simulado = Simulado::findDoUsuario($id, $this->usuarioId());
        if ($simulado === null) {
            $this->naoEncontrado(); // RN012
        }

        $this->render('simulados/resultado', [
            'title'     => 'Resultado do simulado',
            'simulado'  => $simulado,
            'aprovado'  => Simulado::aprovado((int) $simulado['acertos'], (int) $simulado['total_questoes']),
            'respostas' => RespostaSimulado::doSimulado($id),
        ]);
    }

    private function naoEncontrado(): never
    {
        http_response_code(404);
        $this->render('errors/404', ['title' => 'Página não encontrada']);
        exit;
    }

    // Simulados que o próprio usuário já fez (RF013)
    public function historico(): void
    {
        $this->requireLogin();

        $simulados = Simulado::historico($this->usuarioId());
        foreach ($simulados as $i => $s) {
            $simulados[$i]['aprovado'] = Simulado::aprovado((int) $s['acertos'], (int) $s['total_questoes']);
        }

        $this->render('simulados/historico', ['title' => 'Meu histórico', 'simulados' => $simulados]);
    }

    public function delete(int $id): void
    {
        $this->requireLogin();
        $this->checkCsrf();

        if (!Simulado::delete($id, $this->usuarioId())) {
            $this->naoEncontrado(); // RN012
        }

        $this->flash('success', 'Simulado excluído com sucesso.');
        $this->redirect('simulado/historico');
    }
}
