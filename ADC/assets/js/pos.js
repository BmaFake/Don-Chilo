/* ---------- Cobrar ---------- */
async function cargarProductos() {
  const d = await api('productos'); productos = d.productos; sig = d.siguiente;
  $('#cats').innerHTML = ['Todos', ...d.categorias].map((c, i) => `<button data-c="${esc(c)}" class="entrada-item ${c === cat ? 'on' : ''}" style="--i:${i}">${esc(c)}</button>`).join('');
  $$('#cats button').forEach(b => b.onclick = () => { cat = b.dataset.c; cargarProductosVista(); $$('#cats button').forEach(x => x.classList.toggle('on', x === b)); });
  cargarProductosVista(); pintarTicket();
}
function cargarProductosVista() {
  const q = $('#q').value.trim().toLowerCase();
  const l = productos.filter(p => (cat === 'Todos' || p.categoria === cat) && (!q || p.nombre.toLowerCase().includes(q) || (p.codigo_barras || '').includes(q)));
  $('#grid').innerHTML = l.length ? l.map((p, i) => `<button class="prod entrada-item" data-id="${p.id}" style="--i:${i}">
      <div class="foto">${p.imagen ? `<img src="${esc(p.imagen)}" alt="" loading="lazy" onerror="this.replaceWith('🛒')">` : '🛒'}</div>
      <div class="nombre-producto" title="${esc(p.nombre)}">${esc(p.nombre)}</div><div class="precio-producto">${money(p.precio)}</div></button>`).join('')
    : '<p class="vacio" style="color:#555">No se encontraron productos.</p>';
  $$('.prod').forEach(b => b.onclick = () => agregar(+b.dataset.id));
}
$('#q').oninput = cargarProductosVista;
$('#q').onkeydown = e => { // el lector de código de barras termina con Enter
  if (e.key !== 'Enter') return;
  const p = productos.find(p => p.codigo_barras === e.target.value.trim());
  if (p) { agregar(p.id); e.target.value = ''; cargarProductosVista(); }
};
function agregar(id) {
  const p = productos.find(p => p.id === id), l = carrito.find(c => c.id === id);
  l ? l.cant++ : carrito.push({id, nombre:p.nombre, precio:+p.precio, cant:1}); pintarTicket();
}
function cambiar(id, d) {
  const l = carrito.find(c => c.id === id); l.cant += d;
  if (l.cant < 1) carrito = carrito.filter(c => c !== l); pintarTicket();
}
const total = () => carrito.reduce((s, c) => s + c.precio * c.cant, 0);
function pintarTicket() {
  $('#tNum').textContent = String(sig).padStart(2, '0');
  $('#lineas').innerHTML = carrito.length ? carrito.map((c, i) => `<div class="fila entrada-item" style="--i:${i}">
      <span class="qty"><button type="button" onclick="cambiar(${c.id},-1)" aria-label="Quitar uno">-</button><span class="qty-value">${c.cant}</span><button type="button" onclick="cambiar(${c.id},1)" aria-label="Agregar uno">+</button></span>
      <span style="text-align:center">${esc(c.nombre)}</span><span style="text-align:right">${money(c.precio * c.cant)}</span></div>`).join('')
    : '<p class="vacio">Toca un producto para agregarlo al ticket.</p>';
  $('#tot').textContent = money(total()); $('#bCobrar').disabled = !carrito.length;
}

/* ---------- Pago ---------- */
$('#bCobrar').onclick = () => { metodo = 'Efectivo'; $('#paga').value = ''; selMetodo(); $('#pTot').textContent = money(total()); $('#perr').textContent = ''; $('#mPago').classList.remove('hidden'); $('#paga').focus(); calcCambio(); };
$('#bCancel').onclick = () => $('#mPago').classList.add('hidden');
$$('.met button').forEach(b => b.onclick = () => { metodo = b.dataset.m; selMetodo(); });
function selMetodo() { $$('.met button').forEach(b => b.classList.toggle('on', b.dataset.m === metodo)); $('#bloqueEf').classList.toggle('hidden', metodo === 'Tarjeta'); }
function calcCambio() { const c = (+$('#paga').value || 0) - total(); $('#cambio').textContent = '$ ' + (c > 0 ? c : 0).toFixed(2); }
$('#paga').oninput = calcCambio;
$('#bConf').onclick = async () => {
  $('#perr').textContent = '';
  const paga = metodo === 'Tarjeta' ? total() : +$('#paga').value;
  if (metodo === 'Efectivo' && paga < total()) { $('#perr').textContent = 'El efectivo recibido es menor al total.'; return; }
  try {
    const items = carrito.map(c => ({id:c.id, cant:c.cant}));
    const r = await api('venta', {items, metodo, paga});
    imprimir(r.id, paga, r.cambio);
    carrito = []; $('#mPago').classList.add('hidden'); await cargarProductos(); toast('Venta #' + r.id + ' registrada');
  } catch (x) { $('#perr').textContent = x.message; }
};
function imprimir(id, paga, cambio) {
  $('#imp').innerHTML = `<img src="img/logo.png" alt="" style="display:block;margin:0 auto;width:30mm"><h3 style="text-align:center;margin:0">ABARROTES DON CHILO</h3><p style="text-align:center;margin:2px 0">Ticket #${String(id).padStart(2,'0')} — ${new Date().toLocaleString('es-MX')}<br>Atendió: ${esc(user.nombre)}</p><hr>
    <table style="width:100%"><tr><th>Cant</th><th>Producto</th><th style="text-align:right">Importe</th></tr>
    ${carrito.map(c => `<tr><td>${c.cant}</td><td>${esc(c.nombre)}</td><td style="text-align:right">${money(c.precio * c.cant)}</td></tr>`).join('')}</table><hr>
    <p style="text-align:right;margin:2px 0">Total: ${money(total())}<br>${metodo}: ${money(paga)}<br>Cambio: ${money(cambio)}</p><p style="text-align:center">¡Gracias por su compra!</p>`;
  window.print();
}
