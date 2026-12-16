<?php
declare(strict_types=1);
require_once __DIR__.'/reglas.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {http_response_code(405); header('Allow: POST'); exit;}
$datos=leer_cita($_POST, date('Y-m-d'));
if (!$datos) { http_response_code(422); exit('Revisa la fecha, el correo y los datos del vehículo.'); }
require_once __DIR__.'/db.php';
require_once __DIR__.'/registro.php';
$cita=registrar_cita($conn, $datos);
http_response_code(201);
header('Content-Type: text/html; charset=UTF-8');
$exp=escapar($cita['expediente']);
echo <<<HTML
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Cita recibida | Taller Moreno</title><link rel="stylesheet" href="/taller.css"></head><body><main>
<header>Taller Moreno · Getafe</header>
<h1>Solicitud recibida</h1>
<p>El taller revisará tu cita. Guarda este resguardo para consultar su estado.</p>
<div class="resguardo"><span class="resguardo-etiqueta">Nº de expediente</span><span class="resguardo-codigo">{$exp}</span></div>
<p class="acciones"><a class="boton boton-secundario" href="/consulta?exp={$exp}">Consultar esta cita</a> <a class="enlace" href="/">Pedir otra cita</a></p>
</main></body></html>
HTML;

