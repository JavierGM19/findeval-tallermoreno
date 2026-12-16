<?php
declare(strict_types=1);
function escapar(mixed $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function nombre_presupuesto(mixed $nombre): bool {
    return is_string($nombre) && preg_match('/\APRES-[0-9]{4}-[0-9]{3}\.pdf\z/', $nombre) === 1;
}
function estado_valido(mixed $estado): bool {
    return in_array($estado, ['pendiente','en_taller','listo','entregado'], true);
}
// Alfabeto sin 0/O ni 1/I/L: el cliente lo lee o lo copia sin confundir caracteres.
function generar_expediente(): string {
    $alfabeto = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
    $codigo = '';
    for ($i = 0; $i < 6; $i++) {
        $codigo .= $alfabeto[random_int(0, strlen($alfabeto) - 1)];
    }
    return 'TM-'.$codigo;
}
function expediente_valido(mixed $exp): bool {
    return is_string($exp) && preg_match('/\ATM-[ABCDEFGHJKMNPQRSTUVWXYZ23456789]{6}\z/', $exp) === 1;
}
function leer_cita(array $datos, string $hoy): ?array {
    foreach (['nombre','email','fecha','matricula','tipo'] as $k) {
        if (!isset($datos[$k]) || !is_string($datos[$k])) return null;
        $datos[$k]=trim($datos[$k]);
    }
    $f=DateTimeImmutable::createFromFormat('!Y-m-d',$datos['fecha']);
    if (!$f || $f->format('Y-m-d') !== $datos['fecha'] || $datos['fecha'] < $hoy) return null;
    if (mb_strlen($datos['nombre'])<2 || mb_strlen($datos['nombre'])>80) return null;
    if (strlen($datos['email'])>120 || !filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) return null;
    $datos['matricula']=strtoupper($datos['matricula']);
    if (!preg_match('/\A[A-Z0-9 -]{2,15}\z/',$datos['matricula'])) return null;
    if (!in_array($datos['tipo'], ['revision','frenos','emision','diagnostico'],true)) return null;
    return $datos;
}

