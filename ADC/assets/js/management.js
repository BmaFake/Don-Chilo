/* ---------- Empleados y proveedores ---------- */
async function borrar(a, id, msg, recargar) {
  if (!confirm(msg)) return;
  try { await api(a, {id}); recargar(); } catch (x) { toast(x.message); }
}

/* ---------- Modal "Nuevo registro" ---------- */
let regId = null;
const FORMS = {
  emp:  [['nombre','Nombre','👤','text'],['telefono','Teléfono','📞','tel'],['password','Contraseña','🔒','password'],['rol','Rol','🪪','select']],
  prov: [['empresa','Empresa','🏢','text'],['producto','Producto','📦','text'],['dias','Días de surtido','📅','text'],['telefono','Teléfono','📞','tel']]
};

const FIELD_LIMITS = {
  emp: {nombre: 80, telefono: 20},
  prov: {empresa: 100, producto: 100, dias: 60, telefono: 20}
};

function valorRegistro(tipo, registro, campo) {
  if (campo === 'rol') return registro.puesto;
  if (campo === 'dias') return registro.dias_surtido;
  return registro[campo] ?? '';
}

function abrirRegistro(tipo, registro = null) {
  regTipo = tipo;
  regId = registro ? Number(registro.id) : null;
  const editando = regId !== null;
  $('#rerr').textContent = '';
  $('#tituloRegistro').textContent = editando
    ? `Editar ${tipo === 'emp' ? 'empleado' : 'proveedor'}`
    : 'Nuevo registro';
  $('#fReg .acc').textContent = editando ? 'Guardar cambios' : 'Agregar';

  $('#campos').innerHTML = FORMS[tipo].map(([campo, etiqueta, icono, tipoCampo]) => {
    const esPasswordOpcional = editando && tipo === 'emp' && campo === 'password';
    const textoEtiqueta = esPasswordOpcional ? 'Nueva contraseña (opcional)' : etiqueta;
    const limite = FIELD_LIMITS[tipo][campo];
    const valor = editando && campo !== 'password' ? valorRegistro(tipo, registro, campo) : '';

    if (tipoCampo === 'select') {
      const rol = editando ? valorRegistro(tipo, registro, campo) : 'Cajero';
      return `<label class="f" for="r_${campo}">${textoEtiqueta}</label><div class="pill-input"><span class="ico">${icono}</span><select id="r_${campo}" required>
        <option value="Cajero" ${rol === 'Cajero' ? 'selected' : ''}>Cajero</option>
        <option value="Administrador" ${rol === 'Administrador' ? 'selected' : ''}>Administrador</option>
      </select></div>`;
    }

    return `<label class="f" for="r_${campo}">${textoEtiqueta}</label><div class="pill-input"><span class="ico">${icono}</span><input id="r_${campo}" type="${tipoCampo}"${limite ? ` maxlength="${limite}"` : ''}${valor !== '' ? ` value="${esc(valor)}"` : ''}${esPasswordOpcional ? ' autocomplete="new-password"' : ''}${esPasswordOpcional ? '' : ' required'}></div>`;
  }).join('');

  $('#mReg').classList.remove('hidden');
  const primerCampo = $('#campos input:not([type="password"]), #campos select');
  if (primerCampo) primerCampo.focus();
}

function cerrarRegistro() {
  $('#mReg').classList.add('hidden');
  regId = null;
}

$$('[data-nuevo]').forEach(button => button.onclick = () => abrirRegistro(button.dataset.nuevo));
$('#tEmp').addEventListener('click', event => {
  const button = event.target.closest('[data-edit-employee]');
  if (!button) return;
  const employee = empleados.find(item => Number(item.id) === Number(button.dataset.editEmployee));
  if (employee) abrirRegistro('emp', employee);
});
$('#tProv').addEventListener('click', event => {
  const button = event.target.closest('[data-edit-supplier]');
  if (!button) return;
  const supplier = proveedores.find(item => Number(item.id) === Number(button.dataset.editSupplier));
  if (supplier) abrirRegistro('prov', supplier);
});
$('#xReg').onclick = cerrarRegistro;

$('#fReg').onsubmit = async e => {
  e.preventDefault();
  const tipoGuardado = regTipo;
  const idGuardado = regId;
  const body = {};
  FORMS[tipoGuardado].forEach(([campo]) => {
    const value = $('#r_' + campo).value;
    if (campo !== 'password' || value !== '') body[campo] = value;
  });

  const editando = idGuardado !== null;
  if (editando) body.id = idGuardado;
  const action = tipoGuardado === 'emp'
    ? (editando ? 'empleado_edit' : 'empleado_add')
    : (editando ? 'proveedor_edit' : 'proveedor_add');

  try {
    const result = await api(action, body);
    cerrarRegistro();

    if (tipoGuardado === 'emp') {
      if (result.self && user) {
        user.nombre = body.nombre;
        user.puesto = body.rol;
        $('#uNombre').textContent = user.nombre;
        $$('.adm').forEach(button => button.classList.toggle('hidden', user.puesto !== 'Administrador'));
        if (user.puesto !== 'Administrador') {
          $('#tEmp').innerHTML = '';
          $('#tProv').innerHTML = '';
          $('#tProductos').innerHTML = '';
          vista('pos');
        } else {
          await cargarEmp();
        }
      } else {
        await cargarEmp();
      }
    } else {
      await cargarProv();
    }

    toast(editando
      ? `${tipoGuardado === 'emp' ? 'Empleado' : 'Proveedor'} actualizado`
      : 'Registro agregado');
  } catch (x) {
    $('#rerr').textContent = x.message;
  }
};
document.addEventListener('keydown', e => {
  if (e.key !== 'Escape') return;
  $$('.overlay').forEach(overlay => overlay.classList.add('hidden'));
  regId = null;
});
