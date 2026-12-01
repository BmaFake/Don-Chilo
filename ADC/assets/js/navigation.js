/* ---------- Navegación ---------- */
function vista(v) {
  ['pos','emp','prov','prod','reporte'].forEach(x => $('#' + x).classList.toggle('hidden', x !== v));
  animarVista($('#' + v));
  $$('header nav button').forEach(b => b.classList.toggle('on', b.dataset.v === v));
  if (v === 'emp') cargarEmp(); if (v === 'prov') cargarProv();
  if (v === 'prod') cargarProductosAdmin();
  if (v === 'reporte') cargarReporteVentas();
}
$$('header nav button').forEach(b => b.onclick = () => vista(b.dataset.v));
