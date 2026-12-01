<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Aviso;
use App\Validators\AvisoValidator;

// Avisos do sistema: todas as rotas são só do instrutor
class AvisoController extends Controller
{
    public function index(): void
    {
        $this->requireInstrutor();
        // 'lista', porque $avisos já é usado pelo layout
        $this->render('avisos/index', ['title' => 'Avisos', 'lista' => Aviso::all()]);
    }

    public function create(): void
    {
        $this->requireInstrutor();
        $this->render('avisos/create', ['title' => 'Novo aviso']);
    }

    public function store(): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();

        $dados = AvisoValidator::normalizar($_POST);
        $errors = (new AvisoValidator())->validate($dados);

        if ($errors) {
            $this->render('avisos/create', ['title' => 'Novo aviso', 'errors' => $errors, 'old' => $dados]);
            return;
        }

        Aviso::create($dados);
        $this->flash('success', 'Aviso cadastrado com sucesso.');
        $this->redirect('aviso/index');
    }

    public function edit(int $id): void
    {
        $this->requireInstrutor();
        $aviso = $this->buscar($id);

        $this->render('avisos/edit', ['title' => 'Editar aviso', 'aviso' => $aviso, 'old' => $aviso]);
    }

    public function update(int $id): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $aviso = $this->buscar($id);

        $dados = AvisoValidator::normalizar($_POST);
        $errors = (new AvisoValidator())->validate($dados);

        if ($errors) {
            $this->render('avisos/edit', [
                'title'  => 'Editar aviso',
                'aviso'  => $aviso,
                'errors' => $errors,
                'old'    => $dados,
            ]);
            return;
        }

        Aviso::update($id, $dados);
        $this->flash('success', 'Aviso atualizado com sucesso.');
        $this->redirect('aviso/index');
    }

    public function delete(int $id): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $this->buscar($id);

        Aviso::delete($id);
        $this->flash('success', 'Aviso excluído com sucesso.');
        $this->redirect('aviso/index');
    }

    // Ativa ou desativa o aviso
    public function alternar(int $id): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $aviso = $this->buscar($id);

        Aviso::alternar($id);
        $this->flash('success', $aviso['ativo'] ? 'Aviso desativado.' : 'Aviso ativado.');
        $this->redirect('aviso/index');
    }

    // Busca o aviso ou volta para a lista com mensagem
    private function buscar(int $id): array
    {
        $aviso = Aviso::find($id);

        if ($aviso === null) {
            $this->flash('danger', 'Aviso não encontrado.');
            $this->redirect('aviso/index');
        }

        return $aviso;
    }
}
