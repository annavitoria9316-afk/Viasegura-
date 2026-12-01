<?php

declare(strict_types=1);

namespace App\Controllers;

class HomeController extends Controller
{
    // Página inicial: a view muda conforme o perfil de quem acessa
    public function index(): void
    {
        // Conta excluída com a sessão ainda aberta: volta para o login
        if (usuario_logado() !== null) {
            $this->requireLogin();
        }

        $this->render('home/index', ['title' => 'Início']);
    }
}
