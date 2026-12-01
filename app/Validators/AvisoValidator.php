<?php

declare(strict_types=1);

namespace App\Validators;

class AvisoValidator
{
    // Valor do banco => texto mostrado na tela
    public const TIPOS = [
        'info'    => 'Informação (azul)',
        'success' => 'Sucesso (verde)',
        'warning' => 'Atenção (amarelo)',
        'danger'  => 'Urgente (vermelho)',
    ];
    public const PUBLICOS = ['todos' => 'Todos', 'alunos' => 'Alunos', 'instrutores' => 'Instrutores'];

    // Garante que os campos sejam texto, sem espaços nas pontas
    public static function normalizar(array $input): array
    {
        $dados = [];
        foreach (['titulo', 'mensagem', 'tipo', 'publico', 'inicio', 'fim'] as $campo) {
            $valor = $input[$campo] ?? '';
            $dados[$campo] = is_string($valor) ? trim(mb_scrub($valor)) : '';
        }
        $dados['ativo'] = isset($input['ativo']) ? 1 : 0;

        return $dados;
    }

    // Devolve os erros no formato campo => mensagem (vazio = tudo certo)
    public function validate(array $input): array
    {
        $errors = [];

        if ($input['titulo'] === '') {
            $errors['titulo'] = 'Informe o título.';
        } elseif (mb_strlen($input['titulo']) > 120) {
            $errors['titulo'] = 'O título pode ter no máximo 120 caracteres.';
        }

        if ($input['mensagem'] === '') {
            $errors['mensagem'] = 'Escreva a mensagem.';
        } elseif (mb_strlen($input['mensagem']) > 1000) {
            $errors['mensagem'] = 'A mensagem pode ter no máximo 1000 caracteres.';
        }

        if (!isset(self::TIPOS[$input['tipo']])) {
            $errors['tipo'] = 'Escolha o tipo do aviso.';
        }

        if (!isset(self::PUBLICOS[$input['publico']])) {
            $errors['publico'] = 'Escolha quem vai ver o aviso.';
        }

        foreach (['inicio', 'fim'] as $campo) {
            if ($input[$campo] !== '' && !$this->dataValida($input[$campo])) {
                $errors[$campo] = 'Informe uma data válida.';
            }
        }

        // Só compara se as duas datas estiverem certas
        $datasCertas = !isset($errors['inicio']) && !isset($errors['fim']);
        if ($datasCertas && $input['inicio'] !== '' && $input['fim'] !== '' && $input['fim'] < $input['inicio']) {
            $errors['fim'] = 'O fim não pode ser antes do início.';
        }

        return $errors;
    }

    private function dataValida(string $data): bool
    {
        return preg_match('/^([1-9]\d{3})-(\d{2})-(\d{2})$/D', $data, $partes)
            && checkdate((int) $partes[2], (int) $partes[3], (int) $partes[1]);
    }
}
