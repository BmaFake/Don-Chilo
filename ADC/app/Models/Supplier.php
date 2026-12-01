<?php

namespace App\Models;

use PDO;

final class Supplier
{
    public function __construct(private PDO $pdo)
    {
    }

    public function all(): array
    {
        return $this->pdo->query('SELECT * FROM proveedores ORDER BY id')->fetchAll();
    }

    public function create(array $input): void
    {
        $query = $this->pdo->prepare(
            'INSERT INTO proveedores (empresa, producto, dias_surtido, telefono) VALUES (?,?,?,?)'
        );
        $query->execute([
            trim($input['empresa']),
            trim($input['producto']),
            trim($input['dias']),
            trim($input['telefono']),
        ]);
    }

    public function update(int $id, array $input): void
    {
        $query = $this->pdo->prepare(
            'UPDATE proveedores SET empresa = ?, producto = ?, dias_surtido = ?, telefono = ? WHERE id = ?'
        );
        $query->execute([
            $input['empresa'],
            $input['producto'],
            $input['dias'],
            $input['telefono'],
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        $this->pdo->prepare('DELETE FROM proveedores WHERE id = ?')->execute([$id]);
    }
}
