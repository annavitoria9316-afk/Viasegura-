<?php

declare(strict_types=1);

namespace App\Validators;

class TemaValidator
{
    // Garante que os campos sejam texto, sem espaços nas pontas
    public static function normalizar(array $input): array
    {
        $dados = [];
        foreach (['nome', 'descricao'] as $campo) {
            $valor = $input[$campo] ?? '';
            $dados[$campo] = is_string($valor) ? trim(mb_scrub($valor)) : '';
        }

        return $dados;
    }

    // Devolve os erros no formato campo => mensagem (vazio = tudo certo)
    public function validate(array $input): array
    {
        $errors = [];

        if ($input['nome'] === '') {
            $errors['nome'] = 'Informe o nome do tema.';
        } elseif (mb_strlen($input['nome']) > 80) {
            $errors['nome'] = 'O nome pode ter no máximo 80 caracteres.';
        }

        if (mb_strlen($input['descricao']) > 500) {
            $errors['descricao'] = 'A descrição pode ter no máximo 500 caracteres.';
        }

        return $errors;
    }
}
