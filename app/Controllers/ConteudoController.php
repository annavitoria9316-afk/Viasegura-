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
        $this->requireInstrutor();

        $this->render('conteudos/index', [
            'title'     => 'Conteúdos',
            'conteudos' => Conteudo::listar($this->filtros(), false),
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
        $this->formulario('conteudos/create', 'Novo conteúdo');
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
}
