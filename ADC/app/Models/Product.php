<?php

namespace App\Models;

use PDO;

final class Product
{
    public function __construct(private PDO $pdo)
    {
    }

    public function catalog(): array
    {
        $products = $this->pdo->query(
            'SELECT p.id, p.nombre, p.precio, p.imagen, p.codigo_barras, c.nombre AS categoria
             FROM productos p JOIN categorias c ON c.id = p.categoria_id ORDER BY p.nombre'
        )->fetchAll();
        $categories = $this->pdo->query(
            'SELECT nombre FROM categorias ORDER BY id'
        )->fetchAll(PDO::FETCH_COLUMN);
        $nextSale = (int) $this->pdo->query(
            'SELECT COALESCE(MAX(id), 0) + 1 FROM ventas'
        )->fetchColumn();

        return ['productos' => $products, 'categorias' => $categories, 'siguiente' => $nextSale];
    }

    public function allForManagement(): array
    {
        return [
            'productos' => $this->pdo->query(
                'SELECT p.id, p.nombre, p.precio, p.categoria_id, c.nombre AS categoria,
                        p.codigo_barras, p.imagen, p.stock
                 FROM productos p JOIN categorias c ON c.id = p.categoria_id
                 ORDER BY p.nombre'
            )->fetchAll(),
            'categorias' => $this->pdo->query(
                'SELECT id, nombre FROM categorias ORDER BY nombre'
            )->fetchAll(),
        ];
    }

    public function create(array $product): void
    {
        $query = $this->pdo->prepare(
            'INSERT INTO productos (nombre, precio, categoria_id, codigo_barras, imagen, stock)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $query->execute([
            $product['nombre'],
            $product['precio'],
            $product['categoria_id'],
            $product['codigo_barras'],
            $product['imagen'],
            $product['stock'],
        ]);
    }

    public function update(int $id, array $product): void
    {
        $query = $this->pdo->prepare(
            'UPDATE productos
             SET nombre = ?, precio = ?, categoria_id = ?, codigo_barras = ?, imagen = COALESCE(?, imagen), stock = ?
             WHERE id = ?'
        );
        $query->execute([
            $product['nombre'],
            $product['precio'],
            $product['categoria_id'],
            $product['codigo_barras'],
            $product['imagen'],
            $product['stock'],
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        $this->pdo->prepare('DELETE FROM productos WHERE id = ?')->execute([$id]);
    }

    public function categoryExists(int $id): bool
    {
        $query = $this->pdo->prepare('SELECT 1 FROM categorias WHERE id = ?');
        $query->execute([$id]);

        return (bool) $query->fetchColumn();
    }
}
