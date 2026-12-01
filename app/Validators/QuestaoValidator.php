<?php

declare(strict_types=1);

namespace App\Validators;

class QuestaoValidator
{
    private const CAMPOS = [
        'tema_id', 'enunciado', 'alternativa_a', 'alternativa_b',
        'alternativa_c', 'alternativa_d', 'correta', 'explicacao',
    ];

    // Deixa todos os campos do formulário como texto, sem espaços sobrando
    public static function normalizar(array $input): array
    {
        $dados = [];
        foreach (self::CAMPOS as $campo) {
            $valor = $input[$campo] ?? '';
            $dados[$campo] = is_string($valor) ? trim(mb_scrub($valor)) : '';
        }

        return $dados;
    }

    // Devolve os erros no formato campo => mensagem (vazio = tudo certo)
    public static function validate(array $input): array
    {
        $dados = self::normalizar($input);
        $errors = [];

        if (!ctype_digit($dados['tema_id']) || (int) $dados['tema_id'] === 0) {
            $errors['tema_id'] = 'Escolha um tema.';
        }

        foreach (['enunciado' => 'o enunciado', 'explicacao' => 'a explicação'] as $campo => $rotulo) {
            if ($dados[$campo] === '') {
                $errors[$campo] = "Informe $rotulo.";
            } elseif (mb_strlen($dados[$campo]) > 5000) {
                $errors[$campo] = 'O texto pode ter no máximo 5000 caracteres.';
            }
        }

        // RN008: quatro alternativas preenchidas e diferentes entre si
        $usadas = [];
        foreach (['a', 'b', 'c', 'd'] as $letra) {
            $campo = "alternativa_$letra";
            // Ignora maiúsculas e espaços repetidos na comparação
            $texto = preg_replace('/\s+/u', ' ', mb_strtolower($dados[$campo]));

            if ($texto === '') {
                $errors[$campo] = 'Preencha a alternativa ' . strtoupper($letra) . '.';
            } elseif (mb_strlen($dados[$campo]) > 500) {
                $errors[$campo] = 'A alternativa pode ter no máximo 500 caracteres.';
            } elseif (in_array($texto, $usadas, true)) {
                $errors[$campo] = 'Esta alternativa é igual a outra. Escreva uma diferente.';
            }
            $usadas[] = $texto;
        }

        // RN008: uma única alternativa correta
        if (!in_array($dados['correta'], ['A', 'B', 'C', 'D'], true)) {
            $errors['correta'] = 'Escolha a alternativa correta.';
        }

        return $errors;
    }
}
