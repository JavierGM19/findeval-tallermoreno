<?php
declare(strict_types=1);
require_once __DIR__.'/reglas.php';
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET','HEAD'], true)) {http_response_code(405); header('Allow: GET, HEAD'); exit;}
$exp=trim((string)($_GET['exp'] ?? ''));
if ($exp === '' || !expediente_valido($exp)) {http_response_code(422); exit('Ese número de expediente no tiene un formato válido.');}
require_once __DIR__.'/db.php';
require_once __DIR__.'/tarifas.php';
$q=$conn->prepare('SELECT fecha, matricula, tipo, estado FROM citas WHERE expediente=?');
$q->bind_param('s', $exp);
$q->execute();
$cita=$q->get_result()->fetch_assoc();
header('Content-Type: text/html; charset=UTF-8');
if (!$cita) {
    http_response_code(404);
    $cuerpo='<p>No hay ninguna cita con ese expediente. Revisa que lo has copiado completo.</p>';
} else {
    http_response_code(200);
    $precio=calcular_precio($cita['tipo'], 60, 0);
    $cuerpo='<dl class="ficha">'
        .'<dt>Fecha</dt><dd>'.escapar($cita['fecha']).'</dd>'
        .'<dt>Matrícula</dt><dd>'.escapar($cita['matricula']).'</dd>'
        .'<dt>Trabajo</dt><dd>'.escapar($cita['tipo']).'</dd>'
        .'<dt>Estado</dt><dd><span class="estado estado-'.escapar($cita['estado']).'">'.escapar($cita['estado']).'</span></dd>'
        .'<dt>Precio estimado</dt><dd>'.number_format($precio,2,',','.').' €</dd>'
        .'</dl>';
}
$exp_html=escapar($exp);
echo <<<HTML
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Consultar cita | Taller Moreno</title><link rel="stylesheet" href="/taller.css"></head><body><main>
<header>Taller Moreno · Getafe</header>
<h1>Expediente {$exp_html}</h1>
{$cuerpo}
<p class="acciones"><a class="enlace" href="/consulta.html">Consultar otro expediente</a> <a class="enlace" href="/">Volver al inicio</a></p>
</main></body></html>
HTML;
