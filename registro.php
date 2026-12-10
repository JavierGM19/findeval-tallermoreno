<?php
declare(strict_types=1);
// Cliente y cita deben quedar guardados juntos, incluso si falla la segunda escritura.
function registrar_cita(mysqli $conn, array $datos): int {
    $conn->begin_transaction();
    try {
        $q=$conn->prepare('INSERT INTO clientes (nombre,email) VALUES (?,?)');
        $q->bind_param('ss',$datos['nombre'],$datos['email']); $q->execute();
        $id=$conn->insert_id;
        $q=$conn->prepare('INSERT INTO citas (fecha,cliente_id,matricula,tipo,observaciones) VALUES (?,?,?,?,?)');
        $nota='';
        $q->bind_param('sisss',$datos['fecha'],$id,$datos['matricula'],$datos['tipo'],$nota);
        $q->execute();
        $cita=$conn->insert_id;
        $conn->commit();
        return $cita;
    } catch (Throwable $e) {
        $conn->rollback();
        throw $e;
    }
}

