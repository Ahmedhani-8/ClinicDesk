<?php
class Auth
{
    public static function login(array $user)
    {
        $_SESSION['user'] = [
            'id' => (int) ($user['id'] ?? 0),
            'name' => (string) ($user['name'] ?? ''),
            'role' => (string) ($user['role'] ?? ''),
        ];
        session_regenerate_id(true);
    }

    public static function logout()
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_unset();
        session_destroy();
        header('Location: index.php?page=auth&action=login');
        exit;
    }

    public static function check(): bool
    {
        return !empty($_SESSION['user']);
    }

    public static function currentUser(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function role(): string
    {
        $u = self::currentUser();
        return $u['role'] ?? '';
    }

    public static function requireRole(string ...$roles)
    {
        if (!self::check()) {
            header('Location: index.php?page=auth&action=login');
            exit;
        }

        if ($roles !== [] && !in_array(self::role(), $roles, true)) {
            header('HTTP/1.1 403 Forbidden');
            require __DIR__ . '/../views/errors/403.php';
            exit;
        }
    }
}
