<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Tema;
use App\Models\Trilha;
use App\Models\TrilhaAula;
use App\Validators\TrilhaValidator;

class TrilhaController extends Controller
{
    // ----- Administração (só instrutor) -----

    public function index(): void
    {
        $this->requireInstrutor();
        $this->render('trilhas/index', ['title' => 'Trilhas de aulas', 'trilhas' => Trilha::all()]);
    }

    public function create(): void
    {
        $this->requireInstrutor();
        $this->formulario('trilhas/create', 'Nova trilha');
    }

    public function store(): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();

        $dados = TrilhaValidator::normalizar($_POST);
        $errors = $this->validar($dados);

        if ($errors) {
            $this->formulario('trilhas/create', 'Nova trilha', ['errors' => $errors, 'old' => $dados]);
            return;
        }

        $id = Trilha::create($dados);
        $this->flash('success', 'Trilha cadastrada com sucesso. Agora adicione as aulas.');
        $this->redirect('trilha/aulas/' . $id);
    }

    // Mostra o formulário com os temas do select
    private function formulario(string $view, string $titulo, array $dados = []): void
    {
        $this->render($view, $dados + ['title' => $titulo, 'temas' => Tema::all()]);
    }

    // Validação do formulário + tema existente (consulta o banco)
    private function validar(array $dados): array
    {
        $errors = (new TrilhaValidator())->validate($dados);

        if ($dados['tema_id'] !== 0 && Tema::find($dados['tema_id']) === null) {
            $errors['tema_id'] = 'O tema escolhido não existe.';
        }

        return $errors;
    }

    public function edit(int $id): void
    {
        $this->requireInstrutor();
        $trilha = $this->buscar($id);

        $this->formulario('trilhas/edit', 'Editar trilha', ['trilha' => $trilha, 'old' => $trilha]);
    }

    public function update(int $id): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $trilha = $this->buscar($id);

        $dados = TrilhaValidator::normalizar($_POST);
        $errors = $this->validar($dados);

        if ($errors) {
            $this->formulario('trilhas/edit', 'Editar trilha', [
                'trilha' => $trilha,
                'errors' => $errors,
                'old'    => $dados,
            ]);
            return;
        }

        Trilha::update($id, $dados);
        $this->flash('success', 'Trilha atualizada com sucesso.');
        $this->redirect('trilha/index');
    }

    public function delete(int $id): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $this->buscar($id);

        Trilha::delete($id);
        $this->flash('success', 'Trilha excluída com sucesso.');
        $this->redirect('trilha/index');
    }

    // Busca a trilha ou volta para a lista com aviso
    private function buscar(int $id): array
    {
        $trilha = Trilha::find($id);

        if ($trilha === null) {
            $this->flash('danger', 'Trilha não encontrada.');
            $this->redirect('trilha/index');
        }

        return $trilha;
    }

    // Tela de montar as aulas da trilha
    public function aulas(int $id): void
    {
        $this->requireInstrutor();
        $trilha = $this->buscar($id);

        // Separa os conteúdos por tema para o <optgroup>
        $disponiveis = [];
        foreach (TrilhaAula::conteudosDisponiveis($id) as $conteudo) {
            $disponiveis[$conteudo['tema_nome']][] = $conteudo;
        }

        $this->render('trilhas/aulas', [
            'title'       => 'Aulas da trilha',
            'trilha'      => $trilha,
            'aulas'       => TrilhaAula::daTrilha($id, false),
            'disponiveis' => $disponiveis,
        ]);
    }

    public function adicionarAula(int $id): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $this->buscar($id);

        $conteudoId = is_string($_POST['conteudo_id'] ?? null) ? (int) $_POST['conteudo_id'] : 0;
        $disponiveis = array_column(TrilhaAula::conteudosDisponiveis($id), 'id');

        if (in_array($conteudoId, $disponiveis, true) && TrilhaAula::adicionar($id, $conteudoId)) {
            $this->flash('success', 'Aula adicionada.');
        } else {
            $this->flash('danger', 'Escolha um conteúdo que ainda não está na trilha.');
        }

        $this->redirect('trilha/aulas/' . $id);
    }

    public function removerAula(int $aulaId): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $aula = $this->buscarAula($aulaId);

        TrilhaAula::remover($aula);
        $this->flash('success', 'Aula removida da trilha.');
        $this->redirect('trilha/aulas/' . $aula['trilha_id']);
    }

    public function moverAula(int $aulaId, string $direcao): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();

        if (!in_array($direcao, ['cima', 'baixo'], true)) {
            $this->naoEncontrada();
        }

        $aula = $this->buscarAula($aulaId);
        TrilhaAula::mover($aula, $direcao);
        $this->redirect('trilha/aulas/' . $aula['trilha_id']);
    }

    // Busca a aula ou volta para a lista de trilhas com aviso
    private function buscarAula(int $id): array
    {
        $aula = TrilhaAula::find($id);

        if ($aula === null) {
            $this->flash('danger', 'Aula não encontrada.');
            $this->redirect('trilha/index');
        }

        return $aula;
    }

    // ----- Estudar (aluno e instrutor) -----

    public function estudar(): void
    {
        $this->requireLogin();

        $this->render('trilhas/estudar', [
            'title'   => 'Trilhas',
            'trilhas' => Trilha::publicadasComProgresso($this->usuarioId()),
        ]);
    }

    public function ver(int $id): void
    {
        $this->requireLogin();
        $trilha = Trilha::find($id);

        // Para o aluno, trilha não publicada é como se não existisse
        if ($trilha === null || (!$trilha['publicada'] && !is_instrutor())) {
            $this->naoEncontrada();
        }

        $aulas = TrilhaAula::daTrilha($id, true, $this->usuarioId());

        $this->render('trilhas/ver', [
            'title'      => $trilha['titulo'],
            'trilha'     => $trilha,
            'aulas'      => $aulas,
            'concluidas' => array_sum(array_column($aulas, 'concluida')),
        ]);
    }

    // Marca ou desmarca a aula como concluída
    public function concluir(int $aulaId): void
    {
        $this->requireLogin();
        $this->checkCsrf();
        $aula = TrilhaAula::find($aulaId);

        if (
            $aula === null || $aula['situacao'] !== 'publicado'
            || (!$aula['publicada'] && !is_instrutor())
        ) {
            $this->naoEncontrada();
        }

        $concluida = TrilhaAula::alternarConclusao($this->usuarioId(), $aulaId);
        $this->flash('success', $concluida ? 'Aula concluída!' : 'Aula desmarcada.');
        $this->redirect('trilha/ver/' . $aula['trilha_id']);
    }

    private function naoEncontrada(): never
    {
        http_response_code(404);
        $this->render('errors/404', ['title' => 'Página não encontrada']);
        exit;
    }
}
