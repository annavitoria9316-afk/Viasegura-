<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Usuario;
use App\Validators\UsuarioValidator;

// Gerenciamento de usuários: todas as rotas são só do instrutor
class UsuarioController extends Controller
{
    // Lista e pesquisa (RF004): ?q=texto&perfil=aluno
    public function index(): void
    {
        $this->requireInstrutor();

        $q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        $perfil = in_array($_GET['perfil'] ?? '', ['aluno', 'instrutor'], true) ? $_GET['perfil'] : '';

        $this->render('usuarios/index', [
            'title'    => 'Usuários',
            'usuarios' => Usuario::all($q, $perfil),
            'q'        => $q,
            'perfil'   => $perfil,
        ]);
    }
}
