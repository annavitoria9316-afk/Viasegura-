<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Conteudo;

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
        }

        $this->render('home/index', ($dados ?? []) + ['title' => 'Início']);
    }
}
