<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Tema;
use App\Validators\TemaValidator;

// Gerenciamento de temas (RF006): todas as rotas são só do instrutor
class TemaController extends Controller
{
    public function index(): void
    {
        $this->requireInstrutor();
        $this->render('temas/index', ['title' => 'Temas', 'temas' => Tema::allComContagem()]);
    }
}
