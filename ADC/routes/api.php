<?php

use App\Controllers\AuthController;
use App\Controllers\EmployeeController;
use App\Controllers\ProductController;
use App\Controllers\SaleController;
use App\Controllers\SupplierController;
use App\Models\Employee;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Supplier;

$employeeModel = new Employee($pdo);
$employeeController = new EmployeeController($employeeModel);
$routes = [
    'login' => [new AuthController($employeeModel), 'login'],
    'logout' => [new AuthController($employeeModel), 'logout'],
    'me' => [new AuthController($employeeModel), 'me'],
    'productos' => [new ProductController(new Product($pdo)), 'index'],
    'productos_admin' => [new ProductController(new Product($pdo)), 'managementIndex'],
    'producto_add' => [new ProductController(new Product($pdo)), 'create'],
    'producto_edit' => [new ProductController(new Product($pdo)), 'update'],
    'producto_del' => [new ProductController(new Product($pdo)), 'delete'],
    'venta' => [new SaleController(new Sale($pdo)), 'create'],
    'reporte_ventas' => [new SaleController(new Sale($pdo)), 'report'],
    'empleados' => [$employeeController, 'index'],
    'empleado_add' => [$employeeController, 'create'],
    'empleado_edit' => [$employeeController, 'update'],
    'empleado_del' => [$employeeController, 'delete'],
    'proveedores' => [new SupplierController(new Supplier($pdo)), 'index'],
    'proveedor_add' => [new SupplierController(new Supplier($pdo)), 'create'],
    'proveedor_edit' => [new SupplierController(new Supplier($pdo)), 'update'],
    'proveedor_del' => [new SupplierController(new Supplier($pdo)), 'delete'],
];

$action = $_GET['a'] ?? '';
if (!isset($routes[$action])) {
    \App\Core\Api::respond(['error' => 'Acción no encontrada'], 404);
}

[$controller, $method] = $routes[$action];
$controller->$method($input);
