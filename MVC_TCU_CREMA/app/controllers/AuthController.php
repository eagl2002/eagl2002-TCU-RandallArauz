<?php
declare(strict_types=1);

namespace Controllers;

final class AuthController extends BaseController
{
    public function showLogin(): void
    {
        // Evita indexación del login
        header('X-Robots-Tag: noindex, nofollow');

        // Si ya hay sesión, directo al admin
        if (!empty($_SESSION['uid'])) {
            header('Location: /admin');
            exit;
        }

        $this->render(
            __DIR__ . '/../views/auth/login.php',
            ['error' => $_GET['e'] ?? null],
            'Iniciar sesión',
            '8PkBlO5JB3s'
        );
    }

    public function login(): void
    {
        header('X-Robots-Tag: noindex, nofollow');

        $p = $_POST ?: $this->readJsonBody();
        $username = trim((string)($p['username'] ?? ''));
        $password = (string)($p['password'] ?? '');

        if ($username === '' || $password === '') {
            header('Location: /login?e=' . urlencode('Falta usuario o contraseña'));
            exit;
        }

        $stmt = $this->pdo->prepare('SELECT id, username, password_hash, role FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $u = $stmt->fetch();

        if (!$u || !password_verify($password, $u['password_hash'])) {
            header('Location: /login?e=' . urlencode('Credenciales inválidas'));
            exit;
        }

        // OK → sesión + CSRF
        $_SESSION['uid']   = (int)$u['id'];
        $_SESSION['uname'] = $u['username'];
        $_SESSION['role']  = $u['role'] ?? 'admin';
        $_SESSION['csrf']  = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));

        header('Location: /admin');
        exit;
    }

    public function logout(): void
    {
        header('X-Robots-Tag: noindex, nofollow');

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();

        header('Location: /login');
        exit;
    }
}
