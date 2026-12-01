<!DOCTYPE html> 
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Abarrotes Don Chilo</title>
<style>
  #preloader{position:fixed;inset:0;display:grid;place-items:center;z-index:9999;background:#F4F0EA;transition:opacity .45s ease,visibility .45s ease}
  #preloader.oculto{opacity:0;visibility:hidden;pointer-events:none}
  .preloader-box{display:flex;flex-direction:column;align-items:center;gap:14px}
  .preloader-ring{width:58px;height:58px;border:4px solid #EAE3DB;border-top-color:#DE803B;border-right-color:#4B3D31;border-radius:50%;animation:preloader-gira .85s linear infinite}
  .preloader-txt{font:700 13px "Segoe UI",system-ui,sans-serif;color:#4B3D31}
  @keyframes preloader-gira{to{transform:rotate(360deg)}}
</style>
<link rel="stylesheet" href="assets/css/app.css?v=4">
</head>
<body>

<div id="preloader" aria-hidden="true">
  <div class="preloader-box">
    <div class="preloader-ring"></div>
    <span class="preloader-txt">Cargando sistema...</span>
  </div>
</div>

<!-- LOGIN -->
<section id="login" class="entrada-pagina">
  <div class="card">
    <img class="logo.big" src="img/logo.png" alt="Abarrotes Don Chilo">
    <form id="fLogin">
      <div class="pill-input"><span class="ico">👤</span><input id="lu" placeholder="Usuario" autocomplete="username" required></div>
      <div class="pill-input"><span class="ico">🔒</span><input id="lp" type="password" placeholder="Contraseña" autocomplete="current-password" required></div>
      <button class="naranja" style="font-size:18px">Iniciar sesión</button>
      <p class="err" id="lerr"></p>
    </form>
  </div>
</section>

<!-- APP -->
<div id="app" class="hidden">
  <header class="entrada-pagina">
    <img class="logo" src="img/logo.png" alt="Abarrotes Don Chilo">
    <nav>
      <button class="naranja on" data-v="pos">Cobrar</button>
      <button class="naranja adm" data-v="emp">Empleados</button>
      <button class="naranja adm" data-v="prov">Proveedores</button>      
      <button class="naranja adm" data-v="prod">Productos</button>
      <button class="naranja adm" data-v="reporte">Reporte de ventas</button>
    </nav>
    <div class="user"><span id="uNombre">Usuario</span><button id="salir" title="Cerrar sesión" aria-label="Cerrar sesión">⎋</button></div>
  </header>

  <!-- COBRAR -->
  <section id="pos" class="entrada-pagina">
    <div class="catalogo">
      <div class="buscar"><input id="q" placeholder="Buscar por nombre o escanear codigo" autocomplete="off"><button id="bq" aria-label="Buscar">🔍</button></div>
      <div class="cats" id="cats"></div>
      <div class="grid" id="grid"></div>
    </div>
    <div class="ticket">
      <h2>Ticket de venta #<span id="tNum">01</span></h2>
      <div class="lineas">
        <div class="fila h"><span>CANT.</span><span style="text-align:center">PRODUCTO</span><span style="text-align:right">PRECIO</span></div>
        <div id="lineas"></div>
      </div>
      <div class="total"><span>Total:</span><span id="tot">$0.00</span></div>
      <button class="cobrar" id="bCobrar" disabled>COBRAR</button>
    </div>
  </section>

  <!-- EMPLEADOS -->
  <section id="emp" class="entrada-pagina hidden">
    <div class="card panel">
      <div class="top"><span>Empleados</span><button data-nuevo="emp">＋ Nuevo empleado</button></div>
      <div class="table-wrap">
        <table><thead><tr><th>ID</th><th>Nombre</th><th>Puesto</th><th>Teléfono</th><th>Estado</th><th>Acciones</th></tr></thead><tbody id="tEmp"></tbody></table>
      </div>
    </div>
  </section>

  <!-- PROVEEDORES -->
  <section id="prov" class="entrada-pagina hidden">
    <div class="card panel">
      <div class="top"><span>Proveedores</span><button data-nuevo="prov">＋ Agregar proveedor</button></div>
      <div class="table-wrap">
        <table><thead><tr><th>ID</th><th>Empresa</th><th>Producto</th><th>Días de surtido</th><th>Teléfono</th><th>Acciones</th></tr></thead><tbody id="tProv"></tbody></table>
      </div>
    </div>
  </section>

  <!-- PRODUCTOS -->
  <section id="prod" class="entrada-pagina hidden">
    <div class="card panel">
      <div class="top"><span>Productos</span><button id="bNuevoProducto">＋ Nuevo producto</button></div>
      <div class="table-wrap">
        <table><thead><tr><th>ID</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Código de barras</th><th>Imagen</th><th>Acciones</th></tr></thead><tbody id="tProductos"></tbody></table>
      </div>
    </div>
  </section>

  <!-- REPORTE DE VENTAS -->
  <section id="reporte" class="entrada-pagina hidden">
    <div class="card panel">
      <div class="top">
        <span>Reporte de ventas</span>
        <label class="filtro-ventas" for="filtroVentas">
          Periodo
          <select id="filtroVentas">
            <option value="hoy">Hoy</option>
            <option value="mes">Último mes</option>
            <option value="tres_meses">Últimos 3 meses</option>
            <option value="todas">Todas las ventas</option>
          </select>
        </label>
      </div>
      <div class="resumen-ventas">
        <div><span>Ventas</span><strong id="cantidadVentas">0</strong></div>
        <div><span>Total vendido</span><strong id="totalVentas">$0.00</strong></div>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Folio</th><th>Fecha y hora</th><th>Empleado</th><th>Método de pago</th><th>Total</th></tr></thead>
          <tbody id="tReporteVentas"><tr><td colspan="5">Selecciona el módulo para cargar las ventas.</td></tr></tbody>
        </table>
      </div>
    </div>
  </section>
</div>








<!-- MODAL PAGO -->
<div class="overlay hidden" id="mPago">
  <div class="card pago" role="dialog" aria-label="Procesar pago">
    <h2>Procesar pago</h2>
    <div class="r"><span>Total a pagar:</span><span id="pTot">$0.00</span></div>
    <div class="met"><button class="e on" data-m="Efectivo">Efectivo</button><button class="t" data-m="Tarjeta">Tarjeta</button></div>
    <div id="bloqueEf">
      <div class="r" style="border:0;padding-bottom:4px"><span>Paga con:</span><span>$ <input id="paga" type="number" min="0" step="0.5" inputmode="decimal"></span></div>
      <div class="r" style="border:0;padding-top:4px"><span>Cambio a devolver:</span><span id="cambio">$ 0.00</span></div>
    </div>
    <p class="err" id="perr"></p>
    <div class="r" style="padding-bottom:0"></div>
    <button class="conf" id="bConf">Confirmar e imprimir ticket</button>
    <button class="rojo" id="bCancel" style="display:block;margin:10px auto 0;padding:6px 26px;font-size:14px">Cancelar</button>
  </div>
</div>









<!-- MODAL NUEVO REGISTRO -->
<div class="overlay hidden" id="mReg">
  <div class="card modal" role="dialog" aria-label="Nuevo registro">
    <div class="cab"><img class="logo" src="img/logo.png" alt="Abarrotes Don Chilo"><button class="naranja" id="tituloRegistro" style="cursor:default">Nuevo registro</button><button class="cerrar" id="xReg" aria-label="Cerrar">✕</button></div>
    <form id="fReg"><div id="campos"></div><p class="err" id="rerr"></p><button class="acc">Agregar</button></form>
  </div>
</div>

<!-- MODAL PRODUCTO -->
<div class="overlay hidden" id="mProducto">
  <div class="card modal" role="dialog" aria-modal="true" aria-labelledby="tituloProducto">
    <div class="cab">
      <img class="logo" src="img/logo.png" alt="Abarrotes Don Chilo">
      <strong id="tituloProducto">Nuevo producto</strong>
      <button class="cerrar" id="xProducto" type="button" aria-label="Cerrar">✕</button>
    </div>
    <form id="fProducto">
      <label class="f" for="productoNombre">Nombre</label>
      <div class="pill-input"><span class="ico">📦</span><input id="productoNombre" name="nombre" type="text" maxlength="100" required></div>
      <label class="f" for="productoPrecio">Precio</label>
      <div class="pill-input"><span class="ico">$</span><input id="productoPrecio" name="precio" type="number" min="0" max="99999999.99" step="0.01" required></div>
      <label class="f" for="productoCategoria">Categoría</label>
      <div class="pill-input"><span class="ico">🏷️</span><select id="productoCategoria" name="categoria_id" required></select></div>
      <label class="f" for="productoStock">Stock</label>
      <div class="pill-input"><span class="ico">🔢</span><input id="productoStock" name="stock" type="number" min="0" max="2147483647" step="1" required></div>
      <label class="f" for="productoCodigo">Código de barras (opcional)</label>
      <div class="pill-input"><span class="ico">▤</span><input id="productoCodigo" name="codigo_barras" type="text" maxlength="30"></div>
      <label class="f" for="productoImagen">Imagen del producto (opcional)</label>
      <div class="pill-input"><span class="ico">🖼️</span><input id="productoImagen" name="imagen" type="file" accept="image/jpeg,image/png,image/webp,image/gif"></div>
      <p class="imagen-actual" id="productoImagenActual">Puedes subir una imagen JPG, PNG, WEBP o GIF. Si no seleccionas otra al editar, se conservará la actual.</p>
      <p class="err" id="productoError"></p>
      <button class="acc" id="bGuardarProducto">Guardar producto</button>
    </form>
  </div>
</div>

<div id="imp"></div>
<div id="toast" class="hidden"></div>

<script src="assets/js/core.js?v=2"></script>
<script src="assets/js/app.js?v=2"></script>
<script src="assets/js/auth.js"></script>
<script src="assets/js/navigation.js?v=1"></script>
<script src="assets/js/pos.js?v=2"></script>
<script src="assets/js/employees.js"></script>
<script src="assets/js/suppliers.js"></script>
<script src="assets/js/products.js?v=2"></script>
<script src="assets/js/sales-report.js?v=1"></script>
<script src="assets/js/management.js"></script>
</body>
</html>
