/* ---------- Sesión ---------- */
async function entrar(u) {
  user = u; $('#login').classList.add('hidden'); $('#app').classList.remove('hidden');
  animarVista($('#app header'));
  $('#uNombre').textContent = u.nombre;
  $$('.adm').forEach(b => b.classList.toggle('hidden', u.puesto !== 'Administrador'));
  await cargarProductos(); vista('pos');
}
$('#fLogin').onsubmit = async e => {
  e.preventDefault(); $('#lerr').textContent = '';
  try { await entrar(await api('login', {usuario:$('#lu').value, password:$('#lp').value})); $('#lp').value = ''; }
  catch (x) { $('#lerr').textContent = x.message; }
};
$('#salir').onclick = async () => {
  try { await api('logout', {}); }
  catch (x) { console.error('No se pudo confirmar el cierre de sesión:', x); }
  finally { user = null; location.replace('index.php'); }
};
(async () => { try { const u = await api('me'); if (u) entrar(u); } catch {} })();
