<?php
require_once __DIR__.'/sesion.php';
exigir_personal();
require_once __DIR__.'/db.php';
$conn->query('SELECT 1');
header('Content-Type: text/html; charset=UTF-8');
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Estado del servidor — Taller Moreno</title><link rel="stylesheet" href="/panel.css"></head><body>
<header class="cabecera"><span class="marca">Taller Moreno · Panel interno</span></header>
<div class="envoltorio">
<div class="tarjeta tarjeta-estrecha">
<h2>Estado del servidor</h2>
<p class="estado-servidor"><span class="punto punto-ok"></span>Panel y base de datos disponibles.</p>
<p><a class="boton" href="/panel.php">Volver al panel</a></p>
</div></div></body></html>

