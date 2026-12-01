<?php

namespace App\Controllers;

use App\Core\Api;
use App\Models\Employee;

final class EmployeeController
{
    public function __construct(private Employee $employees)
    {
    }

    public function index(array $input): void
    {
        Api::requireAdmin();
        Api::respond($this->employees->all());
    }

    public function create(array $input): void
    {
        Api::requireAdmin();
        $this->employees->create($this->validatedEmployee($input, true));
        Api::respond(['ok' => true]);
    }

    public function update(array $input): void
    {
        $user = Api::requireAdmin();
        if (!isset($input['id']) || !is_scalar($input['id'])) {
            Api::respond(['error' => 'Empleado inválido'], 400);
        }
        $id = filter_var($input['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            Api::respond(['error' => 'Empleado inválido'], 400);
        }

        $employee = $this->validatedEmployee($input, false);
        $this->employees->update($id, $employee);

        $isSelf = $id === (int) $user['id'];
        if ($isSelf) {
            $_SESSION['u']['nombre'] = $employee['nombre'];
            $_SESSION['u']['puesto'] = $employee['rol'];
        }

        Api::respond(['ok' => true, 'self' => $isSelf]);
    }

    public function delete(array $input): void
    {
        $user = Api::requireAdmin();
        Api::requireFields($input, ['id']);
        $id = (int) $input['id'];
        if ($id === (int) $user['id']) {
            Api::respond(['error' => 'No puedes eliminar tu propio usuario'], 400);
        }

        $this->employees->delete($id);
        Api::respond(['ok' => true]);
    }

    private function validatedEmployee(array $input, bool $requirePassword): array
    {
        foreach (['nombre', 'telefono', 'rol', 'password'] as $field) {
            if (array_key_exists($field, $input) && !is_scalar($input[$field])) {
                Api::respond(['error' => "El campo {$field} no es válido"], 400);
            }
        }

        Api::requireFields(
            $input,
            $requirePassword ? ['nombre', 'telefono', 'password', 'rol'] : ['nombre', 'telefono', 'rol']
        );

        $name = trim((string) $input['nombre']);
        $phone = trim((string) $input['telefono']);
        $role = (string) $input['rol'];
        $nameLength = preg_match_all('/./us', $name);
        $phoneLength = preg_match_all('/./us', $phone);

        if ($nameLength === false || $nameLength < 1 || $nameLength > 80) {
            Api::respond(['error' => 'El nombre debe tener entre 1 y 80 caracteres'], 400);
        }
        if ($phoneLength === false || $phoneLength < 1 || $phoneLength > 20) {
            Api::respond(['error' => 'El teléfono debe tener entre 1 y 20 caracteres'], 400);
        }
        if (!in_array($role, ['Administrador', 'Cajero'], true)) {
            Api::respond(['error' => 'Rol inválido'], 400);
        }

        $employee = ['nombre' => $name, 'telefono' => $phone, 'rol' => $role];
        if (isset($input['password']) && trim((string) $input['password']) !== '') {
            $employee['password'] = (string) $input['password'];
        }

        return $employee;
    }
}
