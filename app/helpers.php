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

// Ícone (Bootstrap Icons) de cada tema
function icone_tema(string $nome): string
{
    return match (mb_strtolower(trim($nome))) {
        'sinalização'        => 'sign-stop',
        'infrações'          => 'exclamation-octagon',
        'direção defensiva'  => 'shield-check',
        'primeiros socorros' => 'heart-pulse',
        default              => 'book',
    };
}

// Ícone de cada tipo de conteúdo
function icone_tipo(string $tipo): string
{
    return match ($tipo) {
        'videoaula' => 'play-circle',
        'dica'      => 'lightbulb',
        default     => 'file-earmark-text',
    };
}

// Ícone de cada tipo de aviso (o mesmo serve para as mensagens flash)
function icone_aviso(string $tipo): string
{
    return match ($tipo) {
        'success' => 'check-circle-fill',
        'warning' => 'exclamation-triangle-fill',
        'danger'  => 'exclamation-octagon-fill',
        default   => 'info-circle-fill',
    };
}

// Iniciais do nome, para o avatar: "Anna Vitória" -> AV
function iniciais(string $nome): string
{
    $partes = preg_split('/\s+/u', trim($nome), -1, PREG_SPLIT_NO_EMPTY);
    $letras = mb_substr($partes[0] ?? '?', 0, 1);

    if (count($partes) > 1) {
        $letras .= mb_substr(end($partes), 0, 1);
    }

    return mb_strtoupper($letras);
}

// Rota aberta agora, para destacar o item do menu: 'tema/index'
function rota_atual(): string
{
    $caminho = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    $rota = $_GET['url'] ?? substr($caminho, strlen(BASE_URL));
    $partes = explode('/', is_string($rota) ? trim($rota, '/') : '');

    return strtolower(($partes[0] ?: 'home') . '/' . ($partes[1] ?? 'index'));
}

// Diz se o item do menu é o da página aberta. O painel tem dois itens, por isso compara a rota inteira
function menu_ativo(string $rota): bool
{
    $atual = rota_atual();

    if (str_starts_with($rota, 'painel/') || str_starts_with($rota, 'simulado/historico') || $atual === 'simulado/historico') {
        return $atual === $rota;
    }

    return explode('/', $atual)[0] === explode('/', $rota)[0];
}

// Ícone de cada tipo de campo dos formulários
function icone_campo(string $tipo): string
{
    return match ($tipo) {
        'texto_longo' => 'text-paragraph',
        'numero'      => '123',
        'email'       => 'envelope',
        'data'        => 'calendar-event',
        'selecao'     => 'menu-button-wide',
        'multipla'    => 'ui-checks',
        'sim_nao'     => 'toggle-on',
        default       => 'input-cursor-text',
    };
}

// Cor do Bootstrap conforme a nota: vermelho < 5, amarelo de 5 a 7, verde >= 7
function cor_nota(float $nota): string
{
    return $nota >= 7 ? 'success' : ($nota >= 5 ? 'warning' : 'danger');
}
