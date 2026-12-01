<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Conteudo;
use App\Models\Tema;
use App\Validators\ConteudoValidator;

class ConteudoController extends Controller
{
    // Lista com filtros (RF008): ?tema=1&tipo=dica&q=texto&situacao=rascunho
    public function index(): void
    {
        $this->requireLogin();

        // RN006: quem não é instrutor só vê os publicados
        $this->render('conteudos/index', [
            'title'     => 'Conteúdos',
            'conteudos' => Conteudo::listar($this->filtros(), !is_instrutor()),
            'filtros'   => $this->filtros(),
            'temas'     => Tema::all(),
        ]);
    }

    // Lê os filtros da URL e descarta os valores inválidos
    private function filtros(): array
    {
        $ler = fn (string $campo): string => is_string($_GET[$campo] ?? null) ? trim(mb_scrub($_GET[$campo])) : '';

        return [
            'tema'     => (int) $ler('tema'),
            'tipo'     => isset(ConteudoValidator::TIPOS[$ler('tipo')]) ? $ler('tipo') : '',
            'situacao' => isset(ConteudoValidator::SITUACOES[$ler('situacao')]) ? $ler('situacao') : '',
            'q'        => $ler('q'),
        ];
    }

    public function create(): void
    {
        $this->requireInstrutor();

        // Atalho ?tipo=dica: o formulário abre com o tipo escolhido (tipo inválido é ignorado)
        $tipo = $this->filtros()['tipo'];
        $titulos = ['videoaula' => 'Nova videoaula', 'dica' => 'Nova dica', 'artigo' => 'Novo artigo'];

        $this->formulario('conteudos/create', $titulos[$tipo] ?? 'Novo conteúdo', ['old' => ['tipo' => $tipo]]);
    }

    // Cadastra o conteúdo com o usuário logado como autor (RF007)
    public function store(): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();

        $dados = ConteudoValidator::normalizar($_POST);
        $errors = $this->validar($dados);

        if ($errors) {
            $this->formulario('conteudos/create', 'Novo conteúdo', ['errors' => $errors, 'old' => $dados]);
            return;
        }

        $dados['autor_id'] = $this->usuarioId();
        $dados['publicado_em'] = $this->dataPublicacao($dados['situacao']);

        Conteudo::create($dados);
        $this->flash('success', 'Conteúdo cadastrado com sucesso.');
        $this->redirect('conteudo/index');
    }

    // Mostra o formulário com os temas do select
    private function formulario(string $view, string $titulo, array $dados = []): void
    {
        $this->render($view, $dados + ['title' => $titulo, 'temas' => Tema::all()]);
    }

    // Validação do formulário + tema existente (consulta o banco)
    private function validar(array $dados): array
    {
        $errors = (new ConteudoValidator())->validate($dados);

        if (!isset($errors['tema_id']) && Tema::find($dados['tema_id']) === null) {
            $errors['tema_id'] = 'O tema escolhido não existe.';
        }

        return $errors;
    }

    // Rascunho não tem data; quem já estava publicado mantém a data antiga
    private function dataPublicacao(string $situacao, ?string $dataAtual = null): ?string
    {
        return $situacao === 'publicado' ? ($dataAtual ?? date('Y-m-d H:i:s')) : null;
    }

    public function edit(int $id): void
    {
        $this->requireInstrutor();
        $conteudo = $this->buscar($id);

        $this->formulario('conteudos/edit', 'Editar conteúdo', ['conteudo' => $conteudo, 'old' => $conteudo]);
    }

    public function update(int $id): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $conteudo = $this->buscar($id);

        $dados = ConteudoValidator::normalizar($_POST);
        $errors = $this->validar($dados);

        if ($errors) {
            $this->formulario('conteudos/edit', 'Editar conteúdo', [
                'conteudo' => $conteudo,
                'errors'   => $errors,
                'old'      => $dados,
            ]);
            return;
        }

        $dados['publicado_em'] = $this->dataPublicacao($dados['situacao'], $conteudo['publicado_em']);

        Conteudo::update($id, $dados);
        $this->flash('success', 'Conteúdo atualizado com sucesso.');
        $this->redirect('conteudo/index');
    }

    // Busca o conteúdo ou volta para a lista com aviso
    private function buscar(int $id): array
    {
        $conteudo = Conteudo::find($id);

        if ($conteudo === null) {
            $this->flash('danger', 'Conteúdo não encontrado.');
            $this->redirect('conteudo/index');
        }

        return $conteudo;
    }

    public function delete(int $id): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();
        $this->buscar($id);

        Conteudo::delete($id);
        $this->flash('success', 'Conteúdo excluído com sucesso.');
        $this->redirect('conteudo/index');
    }

    // Página do conteúdo (RF009)
    public function show(int $id): void
    {
        $this->requireLogin();
        $conteudo = Conteudo::find($id);

        // RN006: para o aluno, rascunho é como se não existisse
        if ($conteudo === null || ($conteudo['situacao'] !== 'publicado' && !is_instrutor())) {
            http_response_code(404);
            $this->render('errors/404', ['title' => 'Página não encontrada']);
            return;
        }

        $this->render('conteudos/show', [
            'title'    => $conteudo['titulo'],
            'conteudo' => $conteudo,
            'video'    => Conteudo::youtubeEmbed($conteudo['video_url']),
        ]);
    }
}
