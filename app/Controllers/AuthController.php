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
}
