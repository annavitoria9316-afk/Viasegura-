<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Formulario;

class FormularioController extends Controller
{
    // ----- Administração (só instrutor) -----

    public function index(): void
    {
        $this->requireInstrutor();
        $this->render('formularios/index', ['title' => 'Formulários', 'formularios' => Formulario::all()]);
    }
}
