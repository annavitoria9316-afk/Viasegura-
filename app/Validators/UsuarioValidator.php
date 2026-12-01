<?php

declare(strict_types=1);

namespace App\Validators;

use DateTime;

class UsuarioValidator
{
    // Deixa os dados do formulário no formato do sistema (tudo texto, CPF só números)
    public static function normalizar(array $input): array
    {
        $dados = [];
        foreach (['nome', 'sobrenome', 'email', 'cpf', 'data_nascimento', 'perfil', 'senha', 'senha_confirmacao'] as $campo) {
            $valor = $input[$campo] ?? '';
            $dados[$campo] = is_string($valor) ? $valor : '';
            if (!str_starts_with($campo, 'senha')) {
                $dados[$campo] = trim(mb_scrub($dados[$campo])); // a senha fica como foi digitada
            }
        }
        $dados['email'] = mb_strtolower($dados['email']);
        $dados['cpf'] = preg_replace('/\D/', '', $dados['cpf']);

        return $dados;
    }

    // Devolve os erros no formato campo => mensagem (vazio = tudo certo).
    // Na edição ($senhaObrigatoria = false), CPF e nascimento não mudam e a senha é opcional.
    public function validate(array $input, bool $senhaObrigatoria = true): array
    {
        $errors = [];

        foreach (['nome' => 'nome', 'sobrenome' => 'sobrenome'] as $campo => $rotulo) {
            if ($input[$campo] === '') {
                $errors[$campo] = "Informe o $rotulo.";
            } elseif (mb_strlen($input[$campo]) > 100) {
                $errors[$campo] = "O $rotulo pode ter no máximo 100 caracteres.";
            }
        }

        if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($input['email']) > 150) {
            $errors['email'] = 'Informe um e-mail válido.';
        }

        if (!in_array($input['perfil'], ['aluno', 'instrutor'], true)) {
            $errors['perfil'] = 'Escolha um perfil válido.';
        }

        if ($senhaObrigatoria) {
            if (!self::cpfValido($input['cpf'])) {
                $errors['cpf'] = 'Informe um CPF válido.'; // RN002
            }
            $erroData = $this->erroData($input['data_nascimento']);
            if ($erroData !== null) {
                $errors['data_nascimento'] = $erroData;
            }
        }

        // RN004: só confere a senha se for obrigatória ou se algo foi digitado
        if ($senhaObrigatoria || $input['senha'] !== '' || $input['senha_confirmacao'] !== '') {
            if (mb_strlen($input['senha']) < 8) {
                $errors['senha'] = 'A senha deve ter no mínimo 8 caracteres.';
            } elseif (strlen($input['senha']) > 72 || str_contains($input['senha'], "\0")) {
                $errors['senha'] = 'A senha é longa demais ou tem caracteres inválidos.'; // limite do bcrypt
            } elseif ($input['senha'] !== $input['senha_confirmacao']) {
                $errors['senha_confirmacao'] = 'As senhas não conferem.';
            }
        }

        return $errors;
    }

    // RN002: 11 dígitos, não todos iguais e com os dois dígitos verificadores corretos
    public static function cpfValido(string $cpf): bool
    {
        $cpf = preg_replace('/\D/', '', $cpf);

        if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        // $t = 9 confere o primeiro dígito verificador; $t = 10, o segundo
        for ($t = 9; $t < 11; $t++) {
            $soma = 0;
            for ($i = 0; $i < $t; $i++) {
                $soma += (int) $cpf[$i] * ($t + 1 - $i);
            }
            $digito = ($soma * 10) % 11 % 10;

            if ($digito !== (int) $cpf[$t]) {
                return false;
            }
        }

        return true;
    }

    // RN003: data existente e que não está no futuro
    private function erroData(string $data): ?string
    {
        $d = DateTime::createFromFormat('!Y-m-d', $data);

        if (!$d || $d->format('Y-m-d') !== $data || $data < '1900-01-01') {
            return 'Informe uma data de nascimento válida.';
        }

        return $data > date('Y-m-d') ? 'A data de nascimento não pode ser futura.' : null;
    }
}
