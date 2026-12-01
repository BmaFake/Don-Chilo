let productosAdmin = [];
let categoriasProducto = [];
let productoEditando = null;

async function cargarProductosAdmin() {
  try {
    const data = await api('productos_admin');
    productosAdmin = data.productos;
    categoriasProducto = data.categorias;

    $('#tProductos').innerHTML = productosAdmin.length
      ? productosAdmin.map((product, i) => `<tr class="entrada-item" style="--i:${i}">
          <td>#${product.id}</td>
          <td>${esc(product.nombre)}</td>
          <td>${esc(product.categoria)}</td>
          <td>${money(product.precio)}</td>
          <td>${product.stock}</td>
          <td>${esc(product.codigo_barras || '—')}</td>
          <td>${esc(product.imagen || '—')}</td>
          <td><div class="product-actions">
            <button class="product-edit" type="button" data-edit-product="${product.id}" aria-label="Editar ${esc(product.nombre)}">✏️</button>
            <button class="product-delete" type="button" data-delete-product="${product.id}" aria-label="Eliminar ${esc(product.nombre)}">🗑</button>
          </div></td>
        </tr>`).join('')
      : '<tr><td colspan="8">No hay productos registrados.</td></tr>';
  } catch (error) {
    toast(error.message);
  }
}

function abrirFormularioProducto(product = null) {
  productoEditando = product ? product.id : null;
  $('#fProducto').reset();
  $('#productoError').textContent = '';
  $('#tituloProducto').textContent = product ? 'Editar producto' : 'Nuevo producto';
  $('#bGuardarProducto').textContent = product ? 'Guardar cambios' : 'Guardar producto';
  $('#productoCategoria').innerHTML = categoriasProducto.map(category =>
    `<option value="${category.id}">${esc(category.nombre)}</option>`
  ).join('');

  if (product) {
    $('#productoNombre').value = product.nombre;
    $('#productoPrecio').value = product.precio;
    $('#productoCategoria').value = product.categoria_id;
    $('#productoStock').value = product.stock;
    $('#productoCodigo').value = product.codigo_barras || '';
    $('#productoImagenActual').textContent = product.imagen
      ? `Imagen actual: ${product.imagen}. Si no seleccionas otra, se conservará.`
      : 'Este producto todavía no tiene imagen.';
  } else {
    $('#productoImagenActual').textContent = 'Puedes subir una imagen JPG, PNG, WEBP o GIF.';
  }

  $('#mProducto').classList.remove('hidden');
  $('#productoNombre').focus();
}

$('#bNuevoProducto').onclick = () => abrirFormularioProducto();
$('#xProducto').onclick = () => $('#mProducto').classList.add('hidden');

$('#tProductos').onclick = async event => {
  const editButton = event.target.closest('[data-edit-product]');
  if (editButton) {
    const product = productosAdmin.find(item => Number(item.id) === Number(editButton.dataset.editProduct));
    if (product) abrirFormularioProducto(product);
    return;
  }

  const deleteButton = event.target.closest('[data-delete-product]');
  if (!deleteButton) return;

  const product = productosAdmin.find(item => Number(item.id) === Number(deleteButton.dataset.deleteProduct));
  if (!product || !confirm(`¿Eliminar "${product.nombre}"?`)) return;

  try {
    await api('producto_del', {id: product.id});
    await cargarProductosAdmin();
    toast('Producto eliminado');
  } catch (error) {
    toast(error.message);
  }
};

$('#fProducto').onsubmit = async event => {
  event.preventDefault();
  $('#productoError').textContent = '';

  const body = new FormData($('#fProducto'));
  const action = productoEditando ? 'producto_edit' : 'producto_add';
  if (productoEditando) body.append('id', productoEditando);

  try {
    await api(action, body);
    $('#mProducto').classList.add('hidden');
    await cargarProductosAdmin();
    toast(productoEditando ? 'Producto actualizado' : 'Producto agregado');
  } catch (error) {
    $('#productoError').textContent = error.message;
  }
};
