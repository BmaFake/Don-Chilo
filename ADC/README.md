# Abarrotes Don Chilo

Aplicación PHP y MySQL para punto de venta, empleados y proveedores, organizada por módulos MVC.

## Requisitos

- PHP con PDO MySQL y sesiones habilitadas.
- MySQL/MariaDB.
- Apache (por ejemplo, XAMPP).

## Puesta en marcha

1. Importa `database.sql` en MySQL.
2. Coloca la carpeta `ADC` dentro de `htdocs`.
3. Abre `http://localhost/ADC/`. La interfaz usa `index.php`; `index.html` conserva una redirección para enlaces anteriores.
4. Si hace falta, configura `ADC_DB_HOST`, `ADC_DB_NAME`, `ADC_DB_USER` y `ADC_DB_PASS`. Los valores predeterminados son `localhost`, `don_chilo`, `root` y contraseña vacía.

## Organización

- `app/Controllers/`: control de sesión, catálogo, ventas, empleados y proveedores.
- `app/Models/`: consultas y operaciones de persistencia por entidad.
- `app/Core/`: conexión a base de datos y respuestas/autorización de la API.
- `app/Views/`: vista de la aplicación.
- `routes/api.php`: mapa de acciones de la API a sus controladores.
- `assets/css/` y `assets/js/`: estilos y módulos de interfaz.
- `api.php`: punto de entrada JSON compatible con las llamadas existentes.
- `database.sql` y `img/`: esquema/datos iniciales y recursos de imagen.

El módulo **Productos** permite a los administradores crear, consultar, actualizar y eliminar registros. El formulario utiliza nombre, precio, categoría, stock, código de barras e imagen; las imágenes se pueden subir en formato JPG, PNG, WEBP o GIF (máximo 5 MB) y se guardan en `img/`, junto a las imágenes existentes. Al editar, dejar el selector vacío conserva la imagen actual.

El módulo **Reporte de ventas** muestra las operaciones registradas, el número de ventas y el total vendido. Permite filtrar por hoy, último mes, últimos tres meses o todas las ventas y está disponible para administradores.
