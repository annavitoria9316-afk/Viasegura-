<?php

declare(strict_types=1);

namespace App\Validators;

use DateTime;

class RespostaFormularioValidator
{
    // Monta as respostas (id do campo => texto ou null) usando só os campos do formulário.
    // Na múltipla escolha as opções marcadas viram um texto só, separado por ;
    public static function normalizar(array $campos, mixed $enviadas): array
    {
        $respostas = [];

        foreach ($campos as $campo) {
            $valor = is_array($enviadas) ? ($enviadas[$campo['id']] ?? '') : '';

            if ($campo['tipo'] === 'multipla') {
                $marcadas = array_filter(is_array($valor) ? $valor : [], 'is_string');
                $valor = implode(';', array_unique($marcadas));
            }

            $valor = is_string($valor) ? trim(mb_scrub($valor)) : '';
            $respostas[$campo['id']] = $valor === '' ? null : $valor;
        }

        return $respostas;
    }

    // Devolve os erros no formato campo_ID => mensagem (vazio = tudo certo)
    public function validate(array $campos, array $respostas): array
    {
        $errors = [];

        foreach ($campos as $campo) {
            $valor = $respostas[$campo['id']];

            if ($valor !== null) {
                $erro = $this->erroValor($campo, $valor);
            } else {
                $erro = $campo['obrigatorio'] ? 'Este campo é obrigatório.' : null;
            }

            if ($erro !== null) {
                $errors['campo_' . $campo['id']] = $erro;
            }
        }

        return $errors;
    }

    // Confere o valor de acordo com o tipo do campo
    private function erroValor(array $campo, string $valor): ?string
    {
        $tamanho = mb_strlen($valor);

        [$valido, $mensagem] = match ($campo['tipo']) {
            'texto'       => [$tamanho <= 255, 'Use no máximo 255 caracteres.'],
            'texto_longo' => [$tamanho <= 5000, 'Use no máximo 5000 caracteres.'],
            'numero'      => [$tamanho <= 30 && preg_match('/^-?\d+([.,]\d+)?$/D', $valor), 'Informe um número válido.'],
            'email'       => [$tamanho <= 150 && filter_var($valor, FILTER_VALIDATE_EMAIL), 'Informe um e-mail válido.'],
            'data'        => [$this->dataValida($valor), 'Informe uma data válida.'],
            'selecao'     => [in_array($valor, $campo['lista'], true), 'Escolha uma opção da lista.'],
            'multipla'    => [!array_diff(explode(';', $valor), $campo['lista']), 'Escolha apenas opções da lista.'],
            'sim_nao'     => [in_array($valor, ['Sim', 'Não'], true), 'Escolha Sim ou Não.'],
        };

        return $valido ? null : $mensagem;
    }

    // Data que existe no calendário (31/02, por exemplo, não passa)
    private function dataValida(string $valor): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $valor)) {
            return false;
        }
        $data = DateTime::createFromFormat('!Y-m-d', $valor);

        return $data && $data->format('Y-m-d') === $valor;
    }
}
