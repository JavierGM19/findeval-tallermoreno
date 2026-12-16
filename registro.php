<?php
declare(strict_types=1);
require_once __DIR__.'/reglas.php';
// Cliente y cita deben quedar guardados juntos, incluso si falla la segunda escritura.
// El expediente es aleatorio (no el id) para que el cliente pueda consultar su cita
// sin que nadie adivine la de otro probando números consecutivos.
function registrar_cita(mysqli $conn, array $datos): array {
    $conn->begin_transaction();
    try {
        $q=$conn->prepare('INSERT INTO clientes (nombre,email) VALUES (?,?)');
        $q->bind_param('ss',$datos['nombre'],$datos['email']); $q->execute();
        $id=$conn->insert_id;
        $expediente=generar_expediente();
        $q=$conn->prepare('INSERT INTO citas (fecha,cliente_id,matricula,tipo,observaciones,expediente) VALUES (?,?,?,?,?,?)');
        $nota='';
        $q->bind_param('sissss',$datos['fecha'],$id,$datos['matricula'],$datos['tipo'],$nota,$expediente);
        $q->execute();
        $cita=$conn->insert_id;
        $conn->commit();
        return ['id'=>$cita,'expediente'=>$expediente];
    } catch (Throwable $e) {
        $conn->rollback();
        throw $e;
    }
}

