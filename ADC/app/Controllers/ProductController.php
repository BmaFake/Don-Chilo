<?php

namespace App\Controllers;

use App\Core\Api;
use App\Models\Product;

final class ProductController
{
    public function __construct(private Product $products)
    {
    }

    public function index(array $input): void
    {
        Api::requireAuth();
        Api::respond($this->products->catalog());
    }

    public function managementIndex(array $input): void
    {
        Api::requireAdmin();
        Api::respond($this->products->allForManagement());
    }

    public function create(array $input): void
    {
        Api::requireAdmin();
        $product = $this->validatedProduct($input);
        $product['imagen'] = $this->uploadedImage($product['imagen']);
        $this->products->create($product);
        Api::respond(['ok' => true], 201);
    }

    public function update(array $input): void
    {
        Api::requireAdmin();
        Api::requireFields($input, ['id']);
        $id = filter_var($input['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            Api::respond(['error' => 'Producto inválido'], 400);
        }

        $product = $this->validatedProduct($input);
        $product['imagen'] = $this->uploadedImage($product['imagen']);
        $this->products->update($id, $product);
        Api::respond(['ok' => true]);
    }

    public function delete(array $input): void
    {
        Api::requireAdmin();
        Api::requireFields($input, ['id']);
        $id = filter_var($input['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            Api::respond(['error' => 'Producto inválido'], 400);
        }

        $this->products->delete($id);
        Api::respond(['ok' => true]);
    }

    private function validatedProduct(array $input): array
    {
        foreach (['nombre', 'precio', 'categoria_id', 'stock', 'codigo_barras', 'imagen'] as $field) {
            if (array_key_exists($field, $input) && !is_scalar($input[$field])) {
                Api::respond(['error' => "El campo {$field} no es válido"], 400);
            }
        }
        Api::requireFields($input, ['nombre', 'precio', 'categoria_id', 'stock']);

        $name = trim((string) $input['nombre']);
        $price = filter_var($input['precio'], FILTER_VALIDATE_FLOAT);
        $categoryId = filter_var(
            $input['categoria_id'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $stock = filter_var(
            $input['stock'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0]]
        );
        $barcode = trim((string) ($input['codigo_barras'] ?? ''));
        $image = trim((string) ($input['imagen'] ?? ''));
        $nameLength = preg_match_all('/./u', $name);
        $barcodeLength = preg_match_all('/./u', $barcode);
        $imageLength = preg_match_all('/./u', $image);

        if ($nameLength === false || $nameLength < 1 || $nameLength > 100) {
            Api::respond(['error' => 'El nombre debe tener entre 1 y 100 caracteres'], 400);
        }
        if (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/', (string) $input['precio'])
            || $price === false || !is_finite((float) $price)
            || (float) $price < 0 || (float) $price > 99999999.99) {
            Api::respond(['error' => 'El precio debe ser válido y tener máximo dos decimales'], 400);
        }
        if ($categoryId === false) {
            Api::respond(['error' => 'Selecciona una categoría válida'], 400);
        }
        if (!$this->products->categoryExists($categoryId)) {
            Api::respond(['error' => 'La categoría seleccionada no existe'], 400);
        }
        if ($stock === false) {
            Api::respond(['error' => 'El stock debe ser un entero mayor o igual a cero'], 400);
        }
        if ($barcodeLength === false || $barcodeLength > 30
            || $imageLength === false || $imageLength > 200) {
            Api::respond(['error' => 'El código de barras o la ruta de imagen exceden el límite permitido'], 400);
        }

        return [
            'nombre' => $name,
            'precio' => $price,
            'categoria_id' => $categoryId,
            'codigo_barras' => $barcode === '' ? null : $barcode,
            'imagen' => $image === '' ? null : $image,
            'stock' => $stock,
        ];
    }

    private function uploadedImage(?string $currentImage): ?string
    {
        if (!isset($_FILES['imagen'])) {
            return $currentImage;
        }

        $file = $_FILES['imagen'];
        if (!is_array($file) || !isset($file['error'], $file['tmp_name'], $file['size'])
            || !is_int($file['error']) || !is_string($file['tmp_name']) || !is_int($file['size'])) {
            Api::respond(['error' => 'No se pudo leer la imagen seleccionada'], 400);
        }
        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            return $currentImage;
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            Api::respond(['error' => 'No se pudo subir la imagen seleccionada'], 400);
        }
        if (!is_uploaded_file($file['tmp_name']) || $file['size'] < 1 || $file['size'] > 5 * 1024 * 1024) {
            Api::respond(['error' => 'La imagen debe pesar máximo 5 MB'], 400);
        }

        $imageInfo = getimagesize($file['tmp_name']);
        $mimeTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
        ];
        if ($imageInfo === false || !isset($imageInfo['mime']) || !isset($mimeTypes[$imageInfo['mime']])) {
            Api::respond(['error' => 'Selecciona una imagen JPG, PNG, WEBP o GIF válida'], 400);
        }

        $directory = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'img';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            Api::respond(['error' => 'No se pudo preparar la carpeta para guardar imágenes'], 500);
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $mimeTypes[$imageInfo['mime']];
        if (!move_uploaded_file($file['tmp_name'], $directory . DIRECTORY_SEPARATOR . $filename)) {
            Api::respond(['error' => 'No se pudo guardar la imagen'], 500);
        }

        return 'img/' . $filename;
    }
}
