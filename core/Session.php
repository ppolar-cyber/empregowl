<?php

/**
 * Session
 * Encapsula o gerenciamento de sessão com proteção CSRF e helpers.
 */
class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'secure'   => false,   // true em HTTPS/produção
                'httponly' => true,
                'samesite' => 'Strict',
            ]);
            session_start();
        }
    }

    // ── Dados de sessão ──────────────────────────────────────

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    // ── Autenticação ─────────────────────────────────────────

    public static function login(array $usuario): void
    {
        session_regenerate_id(true); // previne session fixation
        self::set('usuario_id',   $usuario['id']);
        self::set('usuario_email', $usuario['email']);
        self::set('usuario_tipo',  $usuario['tipo']);
    }

    public static function isLoggedIn(): bool
    {
        return self::has('usuario_id');
    }

    public static function getTipo(): ?string
    {
        return self::get('usuario_tipo');
    }

    public static function getId(): ?int
    {
        return self::get('usuario_id');
    }

    public static function requireLogin(string $redirect = '/login'): void
    {
        if (!self::isLoggedIn()) {
            self::set('flash_error', 'Você precisa estar logado para acessar esta página.');
            header('Location: ' . APP_URL . $redirect);
            exit;
        }
    }

    public static function requireTipo(string $tipo, string $redirect = '/'): void
    {
        self::requireLogin();
        if (self::getTipo() !== $tipo) {
            header('Location: ' . APP_URL . $redirect);
            exit;
        }
    }

    // ── CSRF ─────────────────────────────────────────────────

    public static function csrfToken(): string
    {
        if (!self::has('csrf_token')) {
            self::set('csrf_token', bin2hex(random_bytes(32)));
        }
        return self::get('csrf_token');
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . self::csrfToken() . '">';
    }

    public static function verifyCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals(self::csrfToken(), $token)) {
            // Se for requisição AJAX (fetch/XMLHttpRequest), retorna JSON
            $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH'])
                   || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

            // FormData via fetch não envia X-Requested-With por padrão,
            // mas podemos detectar pela ausência de Accept: text/html
            $acceptsHtml = str_contains($_SERVER['HTTP_ACCEPT'] ?? 'text/html', 'text/html');

            http_response_code(403);
            if ($isAjax || !$acceptsHtml) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'message' => 'Token de segurança inválido. Recarregue a página e tente novamente.']);
            } else {
                echo 'Token de segurança inválido. Recarregue a página e tente novamente.';
            }
            exit;
        }
    }

    // ── Flash messages ────────────────────────────────────────

    public static function flash(string $key, string $message): void
    {
        self::set('flash_' . $key, $message);
    }

    public static function getFlash(string $key): ?string
    {
        $msg = self::get('flash_' . $key);
        self::remove('flash_' . $key);
        return $msg;
    }
}
