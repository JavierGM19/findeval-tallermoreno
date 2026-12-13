<?php
declare(strict_types=1);
require_once __DIR__.'/config.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$usuario = getenv('TM_DB_USER');
if (!$usuario) { throw new RuntimeException('Falta la identidad SQL del proceso'); }
$conn = mysqli_init();
// El panel debe poder distinguir una cita ausente de un estado que ya estaba guardado.
$conn->real_connect('localhost', $usuario, '', 'tallermoreno', 0, '/run/mysqld/mysqld.sock', MYSQLI_CLIENT_FOUND_ROWS);
$conn->set_charset('utf8mb4');

