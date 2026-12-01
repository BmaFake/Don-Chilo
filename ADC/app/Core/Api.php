<?php

namespace App\Core;

final class Api
{
    public static function respond($data, int $status = 200): void
    {
        http_response_code($status);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function requireAuth(): array
    {
        if (empty($_SESSION['u'])) {
            self::respond(['error' => 'Inicia sesión para continuar'], 401);
        }

        return $_SESSION['u'];
    }

    public static function requireAdmin(): array
    {
        $user = self::requireAuth();
        if ($user['puesto'] !== 'Administrador') {
            self::respond(['error' => 'Solo el administrador puede hacer esto'], 403);
        }

        return $user;
    }

    public static function requireFields(array $input, array $fields): void
    {
        foreach ($fields as $field) {
            if (!isset($input[$field]) || trim((string) $input[$field]) === '') {
                self::respond(['error' => "Falta el campo: {$field}"], 400);
            }
        }
    }
}
