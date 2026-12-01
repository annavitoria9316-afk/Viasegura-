<?php

declare(strict_types=1);

namespace App\Validators;

class TrilhaValidator
{
    // Textos sem espaços nas pontas; tema_id 0 = sem tema
    public static function normalizar(array $input): array
    {
        $dados = [];
        foreach (['titulo', 'descricao', 'tema_id'] as $campo) {
            $valor = $input[$campo] ?? '';
            $dados[$campo] = is_string($valor) ? trim(mb_scrub($valor)) : '';
        }
        $dados['tema_id'] = (int) $dados['tema_id'];
        $dados['publicada'] = isset($input['publicada']) ? 1 : 0;

        return $dados;
    }

    // Devolve os erros no formato campo => mensagem (vazio = tudo certo)
    public function validate(array $input): array
    {
        $errors = [];

        if ($input['titulo'] === '') {
            $errors['titulo'] = 'Informe o título da trilha.';
        } elseif (mb_strlen($input['titulo']) > 150) {
            $errors['titulo'] = 'O título pode ter no máximo 150 caracteres.';
        }

        if (mb_strlen($input['descricao']) > 2000) {
            $errors['descricao'] = 'A descrição pode ter no máximo 2000 caracteres.';
        }

        return $errors;
    }
}
