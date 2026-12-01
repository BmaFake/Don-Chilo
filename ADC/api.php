<?php

require __DIR__ . '/app/autoload.php';

use App\Core\Api;
use App\Core\Database;
use App\Controllers\AuthController;

session_start();
header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = Database::connect();
} catch (\PDOException $error) {
    if (($_GET['a'] ?? '') === 'logout') {
        AuthController::clearSession();
        Api::respond(['error' => 'La sesión se cerró, pero no se pudo actualizar el estado del usuario'], 500);
    }

    Api::respond(['error' => 'No se pudo conectar a la base de datos'], 500);
}

$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
$input = stripos($contentType, 'multipart/form-data') === 0
    ? $_POST
    : json_decode(file_get_contents('php://input'), true);
$input = is_array($input) ? $input : [];

try {
    require __DIR__ . '/routes/api.php';
} catch (\PDOException $error) {
    Api::respond(
        ['error' => (string) $error->getCode() === '23000'
            ? 'Ese registro ya existe o está en uso'
            : 'Error de base de datos'],
        500
    );
}
