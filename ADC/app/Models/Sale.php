<?php

namespace App\Models;

use PDO;

final class Sale
{
    public function __construct(private PDO $pdo)
    {
    }

    public function create(array $items, string $method, float $paid, int $employeeId): array
    {
        $this->pdo->beginTransaction();

        try {
            $total = 0;
            $details = [];
            $productQuery = $this->pdo->prepare(
                'SELECT id, nombre, precio, stock FROM productos WHERE id = ? FOR UPDATE'
            );

            foreach ($items as $item) {
                $quantity = (int) ($item['cant'] ?? 0);
                $productQuery->execute([(int) ($item['id'] ?? 0)]);
                $product = $productQuery->fetch();

                if (!$product || $quantity < 1) {
                    throw new \DomainException('Producto inválido');
                }
                if ($product['stock'] < $quantity) {
                    throw new \DomainException(
                        "Stock insuficiente de {$product['nombre']} (quedan {$product['stock']})"
                    );
                }

                $total += $product['precio'] * $quantity;
                $details[] = [$product, $quantity];
            }

            if ($method === 'Tarjeta') {
                $paid = $total;
            }
            if ($paid < $total) {
                throw new \DomainException('El pago es menor al total');
            }

            $change = round($paid - $total, 2);
            $this->pdo->prepare(
                'INSERT INTO ventas (empleado_id, total, metodo_pago, paga_con, cambio) VALUES (?,?,?,?,?)'
            )->execute([$employeeId, $total, $method, $paid, $change]);
            $saleId = (int) $this->pdo->lastInsertId();

            $insertDetail = $this->pdo->prepare(
                'INSERT INTO detalle_venta (venta_id, producto_id, cantidad, precio_unitario) VALUES (?,?,?,?)'
            );
            $updateStock = $this->pdo->prepare('UPDATE productos SET stock = stock - ? WHERE id = ?');
            foreach ($details as [$product, $quantity]) {
                $insertDetail->execute([$saleId, $product['id'], $quantity, $product['precio']]);
                $updateStock->execute([$quantity, $product['id']]);
            }

            $this->pdo->commit();
            return ['id' => $saleId, 'total' => $total, 'cambio' => $change];
        } catch (\Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
    }

    public function report(string $period): array
    {
        $periodConditions = [
            'hoy' => 'fecha >= CURDATE()',
            'mes' => 'fecha >= DATE_SUB(NOW(), INTERVAL 1 MONTH)',
            'tres_meses' => 'fecha >= DATE_SUB(NOW(), INTERVAL 3 MONTH)',
            'todas' => null,
        ];
        $condition = $periodConditions[$period];
        $where = $condition === null ? '' : ' WHERE v.' . $condition;

        $sales = $this->pdo->query(
            'SELECT v.id, v.fecha, COALESCE(e.nombre, \'No disponible\') AS empleado,
                    v.metodo_pago, v.total
             FROM ventas v
             LEFT JOIN empleados e ON e.id = v.empleado_id'
             . $where .
            ' ORDER BY v.fecha DESC, v.id DESC'
        )->fetchAll();

        $summary = $this->pdo->query(
            'SELECT COUNT(*) AS cantidad, COALESCE(SUM(v.total), 0) AS total
             FROM ventas v' . $where
        )->fetch();

        return [
            'ventas' => $sales,
            'resumen' => [
                'cantidad' => (int) $summary['cantidad'],
                'total' => (float) $summary['total'],
            ],
        ];
    }
}
