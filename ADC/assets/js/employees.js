let empleados = [];

async function cargarEmp() {
  empleados = await api('empleados');
  $('#tEmp').innerHTML = empleados.map((e, i) => `<tr class="entrada-item" style="--i:${i}"><td>#${e.id}</td><td>${esc(e.nombre)}</td><td>${esc(e.puesto)}</td><td>${esc(e.telefono)}</td>
    <td><span class="tag ${e.estado === 'Activo' ? 'a' : 'i'}">[${e.estado}]</span></td>
    <td><div class="product-actions">
      <button class="product-edit" type="button" data-edit-employee="${e.id}" aria-label="Editar ${esc(e.nombre)}">✏️</button>
      <button class="product-delete del" type="button" onclick="borrar('empleado_del',${e.id},'¿Eliminar a ${esc(e.nombre).replace(/'/g, '')}?',cargarEmp)" aria-label="Eliminar">🗑</button>
    </div></td></tr>`).join('');
}
