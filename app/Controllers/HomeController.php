<?php

declare(strict_types=1);

namespace App\Controllers;

class HomeController extends Controller
{
    // Página inicial: a view muda conforme o perfil de quem acessa
    public function index(): void
    {
        $this->render('home/index', ['title' => 'Início']);
    }
}
