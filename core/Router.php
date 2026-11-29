<?php

/**
 * Router
 * Roteador simples baseado em segmentos da URL.
 * Mapeia /controller/action/param para Controllers e métodos.
 */
class Router
{
    private array $routes = [];

    // ── Registro de rotas ─────────────────────────────────────

    public function get(string $path, string $controller, string $action): void
    {
        $this->routes['GET'][$path] = ['controller' => $controller, 'action' => $action];
    }

    public function post(string $path, string $controller, string $action): void
    {
        $this->routes['POST'][$path] = ['controller' => $controller, 'action' => $action];
    }

    public function any(string $path, string $controller, string $action): void
    {
        $this->routes['GET'][$path]  = ['controller' => $controller, 'action' => $action];
        $this->routes['POST'][$path] = ['controller' => $controller, 'action' => $action];
    }

    // ── Dispatch ──────────────────────────────────────────────

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = $this->parseUri();

        // Tenta rota exata
        if (isset($this->routes[$method][$uri])) {
            $this->run($this->routes[$method][$uri]);
            return;
        }

        // Tenta rota com parâmetro dinâmico (:id)
        foreach ($this->routes[$method] ?? [] as $pattern => $route) {
            $regex = preg_replace('/:([a-z_]+)/', '(?P<$1>[^/]+)', $pattern);
            $regex = '#^' . $regex . '$#';
            if (preg_match($regex, $uri, $matches)) {
                // Injeta parâmetros capturados no $_GET
                foreach ($matches as $key => $value) {
                    if (!is_int($key)) {
                        $_GET[$key] = $value;
                    }
                }
                $this->run($route);
                return;
            }
        }

        // 404
        $this->notFound();
    }

    private function parseUri(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        // Remove o prefixo do subdiretório (ex: /conecta-emprego/public)
        $base = parse_url(APP_URL, PHP_URL_PATH);
        if ($base && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        return '/' . trim($uri, '/');
    }

    private function run(array $route): void
    {
        $controllerName = $route['controller'];
        $action         = $route['action'];

        $file = __DIR__ . '/../app/Controllers/' . $controllerName . '.php';

        if (!file_exists($file)) {
            $this->notFound();
            return;
        }

        require_once $file;

        if (!class_exists($controllerName)) {
            $this->notFound();
            return;
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $action)) {
            $this->notFound();
            return;
        }

        $controller->$action();
    }

    private function notFound(): void
    {
        http_response_code(404);
        // Tenta carregar view de erro
        $view = __DIR__ . '/../app/Views/errors/404.php';
        if (file_exists($view)) {
            require $view;
        } else {
            echo '<h1>404 — Página não encontrada</h1>';
        }
        exit;
    }
}
