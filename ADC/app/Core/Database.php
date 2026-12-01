<?php

namespace App\Core;

use PDO;

final class Database
{
    public static function connect(): PDO
    {
        $host = getenv('ADC_DB_HOST') ?: 'localhost';
        $name = getenv('ADC_DB_NAME') ?: 'don_chilo_respaldo';
        $user = getenv('ADC_DB_USER') ?: 'root';
        $pass = getenv('ADC_DB_PASS') ?: '';

        return new PDO(
            "mysql:host={$host};dbname={$name};charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
}
