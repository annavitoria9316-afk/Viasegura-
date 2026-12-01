<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Configuracao;

// Configurações do site: só o instrutor muda
class ConfigController extends Controller
{
    // Tamanho máximo de cada texto
    private const LIMITES = ['nome_site' => 60, 'titulo_home' => 120, 'texto_home' => 500, 'texto_rodape' => 150];

    public function edit(): void
    {
        $this->requireInstrutor();
        $this->formulario(Configuracao::todas());
    }

    public function update(): void
    {
        $this->requireInstrutor();
        $this->checkCsrf();

        $dados = [];
        foreach (array_keys(Configuracao::PADRAO) as $chave) {
            $valor = $_POST[$chave] ?? '';
            $dados[$chave] = is_string($valor) ? trim(mb_scrub($valor)) : '';
        }

        $errors = $this->validar($dados);

        if ($errors) {
            $this->formulario($dados, $errors);
            return;
        }

        Configuracao::salvar($dados);
        $this->flash('success', 'Configurações salvas com sucesso.');
        $this->redirect('config/edit');
    }

    private function formulario(array $dados, array $errors = []): void
    {
        $this->render('config/edit', [
            'title'   => 'Configurações do site',
            'old'     => $dados,
            'errors'  => $errors,
            'limites' => self::LIMITES,
        ]);
    }

    private function validar(array $dados): array
    {
        $errors = [];

        foreach (self::LIMITES as $chave => $limite) {
            if (mb_strlen($dados[$chave]) > $limite) {
                $errors[$chave] = "Use no máximo $limite caracteres.";
            }
        }

        if ($dados['nome_site'] === '') {
            $errors['nome_site'] = 'Informe o nome do site.';
        }

        if (!preg_match('/^#[0-9a-f]{6}$/iD', $dados['cor_principal'])) {
            $errors['cor_principal'] = 'Escolha uma cor no formato #rrggbb.';
        }

        return $errors;
    }
}
