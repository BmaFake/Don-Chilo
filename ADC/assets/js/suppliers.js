let proveedores = [];

async function cargarProv() {
  proveedores = await api('proveedores');
  $('#tProv').innerHTML = proveedores.map((p, i) => `<tr class="entrada-item" style="--i:${i}"><td>#${String(p.id).padStart(2,'0')}</td><td>${esc(p.empresa)}</td><td>${esc(p.producto)}</td><td>${esc(p.dias_surtido)}</td>
    <td><span class="tag t">${esc(p.telefono)}</span></td>
    <td><div class="product-actions">
      <button class="product-edit" type="button" data-edit-supplier="${p.id}" aria-label="Editar ${esc(p.empresa)}">✏️</button>
      <button class="product-delete del" type="button" onclick="borrar('proveedor_del',${p.id},'¿Eliminar este proveedor?',cargarProv)" aria-label="Eliminar">🗑</button>
    </div></td></tr>`).join('');
}
