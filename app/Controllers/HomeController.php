<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Conteudo;
use App\Models\Painel;
use App\Models\Simulado;
use App\Models\Trilha;
use PDOException;

class HomeController extends Controller
{
    // Página inicial: a view muda conforme o perfil de quem acessa
    public function index(): void
    {
        // Conta excluída com a sessão ainda aberta: volta para o login
        if (usuario_logado() !== null) {
            $this->requireLogin();
        }

        if (usuario_logado() === null) {
            $dados = [
                'numeros' => Conteudo::numerosPublicados(),
                'temas'   => Conteudo::publicadosPorTema(),
            ];
        } elseif (is_instrutor()) {
            $dados = [
                'totais'  => Painel::totais(),
                'ultimos' => Painel::ultimosSimulados(),
            ];
        } else {
            $dados = $this->dadosDoAluno();
        }

        $this->render('home/index', $dados + ['title' => 'Início']);
    }

    // Resumo dos estudos da pessoa logada
    private function dadosDoAluno(): array
    {
        $id = $this->usuarioId();
        $ultimo = Simulado::ultimoDoUsuario($id);

        if ($ultimo !== null) {
            $ultimo['aprovado'] = Simulado::aprovado((int) $ultimo['acertos'], (int) $ultimo['total_questoes']);
        }

        try {
            $trilha = Trilha::maisRecenteDoUsuario($id);
        } catch (PDOException) {
            $trilha = null; // a tabela ainda não foi importada
        }

        return [
            'resumo' => Simulado::resumoDoUsuario($id),
            'ultimo' => $ultimo,
            'trilha' => $trilha,
            'temas'  => Conteudo::publicadosPorTema(),
        ];
    }
}
