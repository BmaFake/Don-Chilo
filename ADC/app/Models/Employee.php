<?php

namespace App\Models;

use PDO;

final class Employee
{
    public function __construct(private PDO $pdo)
    {
    }

    public function authenticate(string $username, string $password): ?array
    {
        $query = $this->pdo->prepare(
            'SELECT id, nombre, puesto FROM empleados WHERE nombre = ? AND password_hash = ?'
        );
        $query->execute([trim($username), hash('sha256', $password)]);
        $employee = $query->fetch();

        return $employee ?: null;
    }

    public function setStatus(int $id, string $status): void
    {
        $this->pdo->prepare('UPDATE empleados SET estado = ? WHERE id = ?')->execute([$status, $id]);
    }

    public function all(): array
    {
        return $this->pdo->query(
            'SELECT id, nombre, puesto, telefono, estado FROM empleados ORDER BY id'
        )->fetchAll();
    }

    public function create(array $input): void
    {
        $query = $this->pdo->prepare(
            'INSERT INTO empleados (nombre, puesto, telefono, password_hash) VALUES (?,?,?,?)'
        );
        $query->execute([
            trim($input['nombre']),
            $input['rol'],
            trim($input['telefono']),
            hash('sha256', $input['password']),
        ]);
    }

    public function update(int $id, array $input): void
    {
        $fields = ['nombre = ?', 'puesto = ?', 'telefono = ?'];
        $values = [$input['nombre'], $input['rol'], $input['telefono']];

        if (isset($input['password'])) {
            $fields[] = 'password_hash = ?';
            $values[] = hash('sha256', $input['password']);
        }

        $values[] = $id;
        $query = $this->pdo->prepare(
            'UPDATE empleados SET ' . implode(', ', $fields) . ' WHERE id = ?'
        );
        $query->execute($values);
    }

    public function delete(int $id): void
    {
        $this->pdo->prepare('DELETE FROM empleados WHERE id = ?')->execute([$id]);
    }
}
