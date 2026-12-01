<?php

namespace App\Controllers;

use App\Core\Api;
use App\Models\Employee;

final class AuthController
{
    public function __construct(private Employee $employees)
    {
    }

    public function login(array $input): void
    {
        Api::requireFields($input, ['usuario', 'password']);
        $user = $this->employees->authenticate($input['usuario'], $input['password']);
        if (!$user) {
            Api::respond(['error' => 'Usuario o contraseña incorrectos'], 401);
        }

        session_regenerate_id(true);
        $_SESSION['u'] = $user;
        $this->employees->setStatus((int) $user['id'], 'Activo');
        Api::respond($user);
    }

    public function logout(array $input): void
    {
        $user = $_SESSION['u'] ?? null;
        self::clearSession();

        if ($user) {
            $this->employees->setStatus((int) $user['id'], 'Inactivo');
        }

        Api::respond(['ok' => true]);
    }

    public static function clearSession(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    public function me(array $input): void
    {
        Api::respond($_SESSION['u'] ?? null);
    }
}
