<?php

namespace App\Controllers;

use App\Core\Api;
use App\Models\Supplier;

final class SupplierController
{
    public function __construct(private Supplier $suppliers)
    {
    }

    public function index(array $input): void
    {
        Api::requireAdmin();
        Api::respond($this->suppliers->all());
    }

    public function create(array $input): void
    {
        Api::requireAdmin();
        $this->suppliers->create($this->validatedSupplier($input));
        Api::respond(['ok' => true]);
    }

    public function update(array $input): void
    {
        Api::requireAdmin();
        if (!isset($input['id']) || !is_scalar($input['id'])) {
            Api::respond(['error' => 'Proveedor inválido'], 400);
        }
        $id = filter_var($input['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            Api::respond(['error' => 'Proveedor inválido'], 400);
        }

        $this->suppliers->update($id, $this->validatedSupplier($input));
        Api::respond(['ok' => true]);
    }

    public function delete(array $input): void
    {
        Api::requireAdmin();
        Api::requireFields($input, ['id']);
        $this->suppliers->delete((int) $input['id']);
        Api::respond(['ok' => true]);
    }

    private function validatedSupplier(array $input): array
    {
        foreach (['empresa', 'producto', 'dias', 'telefono'] as $field) {
            if (array_key_exists($field, $input) && !is_scalar($input[$field])) {
                Api::respond(['error' => "El campo {$field} no es válido"], 400);
            }
        }
        Api::requireFields($input, ['empresa', 'producto', 'dias', 'telefono']);

        $supplier = [];
        $limits = ['empresa' => 100, 'producto' => 100, 'dias' => 60, 'telefono' => 20];
        foreach ($limits as $field => $limit) {
            $value = trim((string) $input[$field]);
            $length = preg_match_all('/./us', $value);
            if ($length === false || $length < 1 || $length > $limit) {
                Api::respond(['error' => "El campo {$field} debe tener entre 1 y {$limit} caracteres"], 400);
            }
            $supplier[$field] = $value;
        }

        return $supplier;
    }
}
