<?php
declare(strict_types=1);
require_once __DIR__.'/config.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$usuario = getenv('TM_DB_USER');
if (!$usuario) { throw new RuntimeException('Falta la identidad SQL del proceso'); }
$conn = new mysqli('localhost', $usuario, '', 'tallermoreno', 0, '/run/mysqld/mysqld.sock');
$conn->set_charset('utf8mb4');

