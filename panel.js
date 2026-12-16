// Mejora visual del estado de cada cita (pastilla de color). Solo cambia lo que
// se ve en el navegador; el HTML que manda el servidor no se toca.
document.querySelectorAll('table tbody tr').forEach(function (fila) {
  var celdas = fila.querySelectorAll('td');
  var celdaEstado = celdas[6]; // N.º, Fecha, Cliente, Matrícula, Tipo, Precio, Estado…
  if (!celdaEstado) return;
  var texto = celdaEstado.textContent.trim();
  if (!/^(pendiente|en_taller|listo|entregado)$/.test(texto)) return;
  celdaEstado.innerHTML = '';
  var pastilla = document.createElement('span');
  pastilla.className = 'estado-realce ' + texto;
  pastilla.textContent = texto;
  celdaEstado.appendChild(pastilla);
});
