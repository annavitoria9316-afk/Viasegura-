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

    public function edit(int $id): void
    {
        $this->requireInstrutor();
        $usuario = $this->buscar($id);

        $this->render('usuarios/edit', ['title' => 'Editar usuário', 'usuario' => $usuario, 'old' => $usuario]);
    }

    public function update(int $id): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $usuario = $this->buscar($id);

        $dados = UsuarioValidator::normalizar($_POST);
        if ($id === $this->usuarioId()) {
            $dados['perfil'] = $usuario['perfil']; // ninguém muda o próprio perfil
        }

        $errors = (new UsuarioValidator())->validate($dados, false);
        if (!isset($errors['email']) && Usuario::emailExists($dados['email'], $id)) {
            $errors['email'] = 'Este e-mail já está cadastrado.';
        }

        if ($errors) {
            $this->render('usuarios/edit', [
                'title'   => 'Editar usuário',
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

        $this->flash('success', 'Usuário atualizado com sucesso.');
        $this->redirect('usuario/index');
    }

    // Busca o usuário ou volta para a lista com aviso
    private function buscar(int $id): array
    {
        $usuario = Usuario::find($id);

        if ($usuario === null) {
            $this->flash('danger', 'Usuário não encontrado.');
            $this->redirect('usuario/index');
        }

        return $usuario;
    }

    // Exclui o usuário e, por CASCADE, os simulados dele (RF003, RN013)
    public function delete(int $id): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $this->buscar($id);

        if ($id === $this->usuarioId()) {
            $this->flash('danger', 'Você não pode excluir a sua própria conta.');
        } elseif (Usuario::ehAutorDeConteudo($id)) {
            $this->flash('danger', 'Este usuário é autor de conteúdos e não pode ser excluído.');
        } else {
            Usuario::delete($id);
            $this->flash('success', 'Usuário excluído com sucesso.');
        }

        $this->redirect('usuario/index');
    }
}
