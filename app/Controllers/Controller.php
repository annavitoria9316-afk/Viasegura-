<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Aviso;
use App\Models\Configuracao;
use App\Models\Usuario;

// Classe base: todos os controllers do sistema herdam dela
abstract class Controller
{
    // Carrega a view e coloca o resultado dentro do layout
    protected function render(string $view, array $data = []): void
    {
        $data += ['title' => 'Início', 'errors' => [], 'old' => []];
        // Toda view recebe as configurações do site e os avisos de quem está vendo
        $data['site'] = Configuracao::todas();
        $data['avisos'] = Aviso::ativosPara(usuario_logado()['perfil'] ?? null);
        $arquivoView = dirname(__DIR__) . '/Views/' . $view . '.php';

        extract($data); // cada chave do array vira uma variável na view

        ob_start();
        require $arquivoView;
        $content = ob_get_clean();

        require dirname(__DIR__) . '/Views/layouts/main.php';
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }

    // Guarda uma mensagem para ser exibida na próxima página
    protected function flash(string $tipo, string $msg): void
    {
        $_SESSION['flash'] = ['tipo' => $tipo, 'msg' => $msg];
    }

    // Confere se o formulário foi enviado pelo próprio sistema
    protected function checkCsrf(): void
    {
        $enviado = $_POST['csrf_token'] ?? '';
        $esperado = $_SESSION['csrf_token'] ?? '';

        if (!is_string($enviado) || $esperado === '' || !hash_equals($esperado, $enviado)) {
            http_response_code(419);
            exit('Sessão expirada ou formulário inválido. Volte, recarregue a página e tente de novo.');
        }
    }

    protected function requireLogin(): void
    {
        // Relê o usuário do banco: pode ter sido excluído ou mudado de perfil
        $usuario = usuario_logado() ? Usuario::find($this->usuarioId()) : null;

        if ($usuario === null) {
            unset($_SESSION['usuario']);
            $this->flash('warning', 'Entre na sua conta para acessar esta página.');
            $this->redirect('auth/login');
        }

        $_SESSION['usuario']['nome'] = $usuario['nome'];
        $_SESSION['usuario']['perfil'] = $usuario['perfil'];
    }

    protected function requireInstrutor(): void
    {
        $this->requireLogin();

        if (!is_instrutor()) {
            http_response_code(403);
            $this->render('errors/403', ['title' => 'Acesso negado']);
            exit;
        }
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function usuarioId(): int
    {
        return (int) (usuario_logado()['id'] ?? 0);
    }
}
