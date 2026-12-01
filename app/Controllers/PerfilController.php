<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Usuario;
use App\Validators\UsuarioValidator;

// O usuário logado edita os próprios dados (RF002)
class PerfilController extends Controller
{
    public function edit(): void
    {
        $this->requireLogin();
        $usuario = Usuario::find($this->usuarioId());

        $this->render('perfil/edit', ['title' => 'Meu perfil', 'usuario' => $usuario, 'old' => $usuario]);
    }

    public function update(): void
    {
        $this->requireLogin();
        $this->checkCsrf();

        $id = $this->usuarioId();
        $usuario = Usuario::find($id);

        $dados = UsuarioValidator::normalizar($_POST);
        $dados['perfil'] = $usuario['perfil']; // ninguém muda o próprio perfil

        $errors = (new UsuarioValidator())->validate($dados, false);
        if (!isset($errors['email']) && Usuario::emailExists($dados['email'], $id)) {
            $errors['email'] = 'Este e-mail já está cadastrado.';
        }

        if ($errors) {
            $this->render('perfil/edit', [
                'title'   => 'Meu perfil',
                'usuario' => $usuario,
                'errors'  => $errors,
                'old'     => $dados,
            ]);
            return;
        }

        Usuario::update($id, $dados);
        if ($dados['senha'] !== '') {
            Usuario::updateSenha($id, $dados['senha']);
        }

        $this->flash('success', 'Perfil atualizado com sucesso.');
        $this->redirect('perfil/edit');
    }
}
