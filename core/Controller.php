<?php

/**
 * Controller base
 * Fornece renderização de views e redirecionamentos para todos os Controllers.
 */
abstract class Controller
{
    /**
     * Renderiza uma view passando variáveis como array associativo.
     *
     * Exemplo: $this->view('vagas/listagem', ['vagas' => $vagas]);
     */
    protected function view(string $view, array $data = []): void
    {
        // Extrai o array para variáveis locais acessíveis na view
        extract($data, EXTR_SKIP);

        $viewPath = __DIR__ . '/../app/Views/' . $view . '.php';

        if (!file_exists($viewPath)) {
            http_response_code(500);
            die("View não encontrada: {$view}");
        }

        require $viewPath;
    }

    /**
     * Redireciona para uma URL relativa à APP_URL.
     */
    protected function redirect(string $path): void
    {
        header('Location: ' . APP_URL . $path);
        exit;
    }

    /**
     * Redireciona com uma mensagem flash.
     */
    protected function redirectWith(string $path, string $type, string $message): void
    {
        Session::flash($type, $message);
        $this->redirect($path);
    }

    /**
     * Retorna JSON (para requisições AJAX).
     */
    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Sanitiza entrada do usuário.
     */
    protected function sanitize(string $value): string
    {
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Verifica se a requisição é POST.
     */
    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Lê POST com fallback.
     */
    protected function post(string $key, mixed $default = ''): mixed
    {
        return $_POST[$key] ?? $default;
    }

    /**
     * Lê GET com fallback.
     */
    protected function get(string $key, mixed $default = ''): mixed
    {
        return $_GET[$key] ?? $default;
    }
}
