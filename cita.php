<?php
declare(strict_types=1);
require_once __DIR__.'/reglas.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {http_response_code(405); header('Allow: POST'); exit;}
$datos=leer_cita($_POST, date('Y-m-d'));
if (!$datos) { http_response_code(422); exit('Revisa la fecha, el correo y los datos del vehículo.'); }
require_once __DIR__.'/db.php';
$conn->begin_transaction();
try {
    $q=$conn->prepare('INSERT INTO clientes (nombre,email) VALUES (?,?)');
    $q->bind_param('ss',$datos['nombre'],$datos['email']); $q->execute();
    $id=$conn->insert_id;
    $q=$conn->prepare('INSERT INTO citas (fecha,cliente_id,matricula,tipo,observaciones) VALUES (?,?,?,?,?)');
    $nota='';
    $q->bind_param('sisss',$datos['fecha'],$id,$datos['matricula'],$datos['tipo'],$nota);$q->execute();
    $conn->commit();
} catch (Throwable $e) { $conn->rollback(); throw $e; }
http_response_code(201);
header('Content-Type: text/html; charset=UTF-8');
echo '<!doctype html><html lang="es"><title>Cita recibida</title><h1>Solicitud de cita recibida</h1><p>El taller revisará tu solicitud.</p><a href="/">Volver</a></html>';

