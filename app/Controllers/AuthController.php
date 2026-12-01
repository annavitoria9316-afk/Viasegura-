<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Usuario;
use App\Validators\UsuarioValidator;

class AuthController extends Controller
{
    // Formulário de cadastro do visitante
    public function register(): void
    {
        $this->soVisitante();
        $this->render('auth/register', ['title' => 'Criar conta']);
    }

    // Grava o cadastro do visitante
    public function store(): void
    {
        $this->soVisitante();
        $this->checkCsrf();

        $dados = UsuarioValidator::normalizar($_POST);
        $dados['perfil'] = 'aluno'; // RN005: ignora qualquer perfil enviado

        $errors = (new UsuarioValidator())->validate($dados);

        // RN001
        if (!isset($errors['email']) && Usuario::emailExists($dados['email'])) {
            $errors['email'] = 'Este e-mail já está cadastrado.';
        }
        if (!isset($errors['cpf']) && Usuario::cpfExists($dados['cpf'])) {
            $errors['cpf'] = 'Este CPF já está cadastrado.';
        }

        if ($errors) {
            $this->render('auth/register', ['title' => 'Criar conta', 'errors' => $errors, 'old' => $dados]);
            return;
        }

        Usuario::create($dados);
        $this->flash('success', 'Conta criada! Entre com seu e-mail e senha.');
        $this->redirect('auth/login');
    }

    // Quem já entrou não precisa das telas de login e cadastro
    private function soVisitante(): void
    {
        if (usuario_logado() !== null) {
            $this->redirect('home/index');
        }
    }

    public function login(): void
    {
        $this->soVisitante();
        $this->render('auth/login', ['title' => 'Entrar']);
    }

    // Confere e-mail e senha e abre a sessão (RF005)
    public function authenticate(): void
    {
        $this->soVisitante();
        $this->checkCsrf();

        $dados = UsuarioValidator::normalizar($_POST);
        $usuario = Usuario::findByEmail($dados['email']);

        if ($usuario === null || !password_verify($dados['senha'], $usuario['senha_hash'])) {
            $this->render('auth/login', [
                'title'  => 'Entrar',
                'errors' => ['email' => 'E-mail ou senha inválidos.'],
                'old'    => $dados,
            ]);
            return;
        }

        session_regenerate_id(true); // evita reaproveitar o id de sessão antigo
        unset($_SESSION['csrf_token']);
        $_SESSION['usuario'] = [
            'id'     => (int) $usuario['id'],
            'nome'   => $usuario['nome'],
            'perfil' => $usuario['perfil'],
        ];

        $this->redirect('home/index');
    }

    public function logout(): void
    {
        $this->checkCsrf();

        $_SESSION = [];
        session_destroy();

        $this->redirect('home/index');
    }
}
