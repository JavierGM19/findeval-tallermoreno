<?php
declare(strict_types=1);
require_once __DIR__.'/reglas.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {http_response_code(405); header('Allow: POST'); exit;}
$datos=leer_cita($_POST, date('Y-m-d'));
if (!$datos) { http_response_code(422); exit('Revisa la fecha, el correo y los datos del vehículo.'); }
require_once __DIR__.'/db.php';
require_once __DIR__.'/registro.php';
registrar_cita($conn, $datos);
http_response_code(201);
header('Content-Type: text/html; charset=UTF-8');
echo '<!doctype html><html lang="es"><title>Cita recibida</title><h1>Solicitud de cita recibida</h1><p>El taller revisará tu solicitud.</p><a href="/">Volver</a></html>';

