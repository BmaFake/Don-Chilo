<?php

namespace App\Controllers;

use App\Core\Api;
use App\Models\Sale;

final class SaleController
{
    public function __construct(private Sale $sales)
    {
    }

    public function create(array $input): void
    {
        $user = Api::requireAuth();
        $items = $input['items'] ?? [];
        $method = $input['metodo'] ?? '';

        if (!$items || !in_array($method, ['Efectivo', 'Tarjeta'], true)) {
            Api::respond(['error' => 'Venta inválida'], 400);
        }

        $paid = $method === 'Tarjeta' ? 0 : (float) ($input['paga'] ?? 0);
        try {
            Api::respond($this->sales->create($items, $method, $paid, (int) $user['id']));
        } catch (\DomainException $error) {
            Api::respond(['error' => $error->getMessage()], 400);
        }
    }

    public function report(array $input): void
    {
        Api::requireAdmin();
        $period = $input['periodo'] ?? 'todas';
        if (!is_string($period) || !in_array($period, ['hoy', 'mes', 'tres_meses', 'todas'], true)) {
            Api::respond(['error' => 'Selecciona un periodo de ventas válido'], 400);
        }

        Api::respond($this->sales->report($period));
    }
}
