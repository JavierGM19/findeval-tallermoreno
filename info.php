<?php
require_once __DIR__.'/sesion.php';
exigir_personal();
require_once __DIR__.'/db.php';
$conn->query('SELECT 1');
header('Content-Type: text/plain; charset=UTF-8');
echo "Panel y base de datos disponibles.\n";

