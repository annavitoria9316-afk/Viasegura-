<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Painel;

// Central de administração, só do instrutor
class AdminController extends Controller
{
    public function index(): void
    {
        $this->requireInstrutor();
        $this->render('admin/index', ['title' => 'Administração', 'totais' => Painel::totais()]);
    }
}
