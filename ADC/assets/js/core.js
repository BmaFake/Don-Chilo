const $ = s => document.querySelector(s), $$ = s => [...document.querySelectorAll(s)];
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const money = n => '$' + Number(n).toFixed(2);
let user = null, productos = [], cat = 'Todos', carrito = [], sig = 1, metodo = 'Efectivo', regTipo = '';

async function api(a, body) {
  const options = body
    ? body instanceof FormData
      ? {method:'POST', body}
      : {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(body)}
    : {};
  const r = await fetch('api.php?a=' + a, options);
  let d; try { d = await r.json(); } catch { throw new Error('Respuesta inválida del servidor. ¿Está Apache/MySQL encendido en XAMPP?'); }
  if (r.status === 401 && a !== 'login' && a !== 'logout') location.replace('index.php');
  if (!r.ok) throw new Error(d.error || 'Error');
  return d;
}
function toast(t) { const e = $('#toast'); e.textContent = t; e.classList.remove('hidden'); setTimeout(() => e.classList.add('hidden'), 2600); }
