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

    public function create(): void
    {
        $this->requireInstrutor();
        $this->render('usuarios/create', ['title' => 'Novo usuário']);
    }

    public function store(): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();

        $dados = UsuarioValidator::normalizar($_POST);
        $errors = (new UsuarioValidator())->validate($dados);

        // RN001
        if (!isset($errors['email']) && Usuario::emailExists($dados['email'])) {
            $errors['email'] = 'Este e-mail já está cadastrado.';
        }
        if (!isset($errors['cpf']) && Usuario::cpfExists($dados['cpf'])) {
            $errors['cpf'] = 'Este CPF já está cadastrado.';
        }

        if ($errors) {
            $this->render('usuarios/create', ['title' => 'Novo usuário', 'errors' => $errors, 'old' => $dados]);
            return;
        }

        Usuario::create($dados);
        $this->flash('success', 'Usuário cadastrado com sucesso.');
        $this->redirect('usuario/index');
    }
}
