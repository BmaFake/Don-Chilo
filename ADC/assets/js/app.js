function ocultarPreloader() {
  const preloader = document.getElementById('preloader');
  if (!preloader || preloader.classList.contains('oculto')) return;

  const reducirMovimiento = window.matchMedia
    && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!reducirMovimiento) {
    preloader.addEventListener('transitionend', () => preloader.remove(), {once: true});
  }
  preloader.classList.add('oculto');

  if (reducirMovimiento) {
    preloader.remove();
  } else {
    setTimeout(() => preloader.remove(), 500);
  }
}

function animarVista(elemento) {
  if (!elemento) return;
  elemento.classList.remove('entrada-pagina');
  void elemento.offsetWidth;
  elemento.classList.add('entrada-pagina');
}

if (document.readyState === 'complete') {
  ocultarPreloader();
} else {
  window.addEventListener('load', ocultarPreloader, {once: true});
}
setTimeout(ocultarPreloader, 5000);