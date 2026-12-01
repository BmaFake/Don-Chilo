async function cargarReporteVentas() {
  const tableBody = $('#tReporteVentas');
  tableBody.innerHTML = '<tr><td colspan="5">Cargando ventas...</td></tr>';

  try {
    const report = await api('reporte_ventas', {periodo: $('#filtroVentas').value});
    $('#cantidadVentas').textContent = report.resumen.cantidad;
    $('#totalVentas').textContent = money(report.resumen.total);
    tableBody.innerHTML = report.ventas.length
      ? report.ventas.map(sale => `<tr>
          <td>#${sale.id}</td>
          <td>${esc(new Date(String(sale.fecha).replace(' ', 'T')).toLocaleString('es-MX'))}</td>
          <td>${esc(sale.empleado)}</td>
          <td>${esc(sale.metodo_pago)}</td>
          <td>${money(sale.total)}</td>
        </tr>`).join('')
      : '<tr><td colspan="5">No hay ventas en este periodo.</td></tr>';
  } catch (error) {
    tableBody.innerHTML = `<tr><td colspan="5">${esc(error.message)}</td></tr>`;
    toast(error.message);
  }
}

$('#filtroVentas').onchange = cargarReporteVentas;
