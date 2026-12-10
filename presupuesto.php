<?php
require_once __DIR__.'/sesion.php';
exigir_personal();
require_once __DIR__.'/config.php';
$n = $_GET['f'] ?? 'PRES-2026-001.txt';
if (!nombre_presupuesto($n) || !is_file(RUTA_PRESUPUESTOS.'/'.$n)) {http_response_code(404); exit;}
header('Content-Type: text/plain; charset=UTF-8');
header('Content-Disposition: attachment; filename="'.$n.'"');
readfile(RUTA_PRESUPUESTOS.'/'.$n);

