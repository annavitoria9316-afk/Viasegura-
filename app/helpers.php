<?php

declare(strict_types=1);

// Funções globais usadas nas views e nos controllers.

// Escapa o texto antes de exibir (proteção contra XSS)
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Monta o endereço de uma rota: url('tema/edit/3')
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

// Monta o endereço de um arquivo de public/: asset('css/style.css')
function asset(string $path): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

// Campo oculto com o token CSRF da sessão (cria o token na primeira vez)
function csrf_field(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">';
}

function usuario_logado(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

function is_instrutor(): bool
{
    return (usuario_logado()['perfil'] ?? '') === 'instrutor';
}

// 52998224725 -> 529.982.247-25
function formatar_cpf(string $cpf): string
{
    return preg_replace('/^(\d{3})(\d{3})(\d{3})(\d{2})$/', '$1.$2.$3-$4', $cpf);
}

// 2026-03-25 -> 25/03/2026 (com a hora, se pedido)
function formatar_data(?string $data, bool $comHora = false): string
{
    $tempo = $data ? strtotime($data) : false;

    return $tempo === false ? '' : date($comHora ? 'd/m/Y H:i' : 'd/m/Y', $tempo);
}

// Valor já digitado em um campo do formulário, escapado
function old(array $old, string $campo, string $padrao = ''): string
{
    $valor = $old[$campo] ?? $padrao;

    return is_scalar($valor) ? e((string) $valor) : '';
}

// Classe do Bootstrap para campo com erro
function campo_invalido(array $errors, string $campo): string
{
    return isset($errors[$campo]) ? ' is-invalid' : '';
}

// Mensagem de erro que aparece abaixo do campo
function erro_campo(array $errors, string $campo): string
{
    return isset($errors[$campo])
        ? '<div class="invalid-feedback">' . e($errors[$campo]) . '</div>'
        : '';
}
