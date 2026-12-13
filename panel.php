<?php
require_once __DIR__.'/sesion.php';
exigir_personal();
require_once __DIR__.'/db.php';
require_once __DIR__.'/tarifas.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_formulario();
    $esEstado = array_key_exists('estado', $_POST);
    $id = filter_var($_POST[$esEstado ? 'cita_id' : 'nota_id'] ?? null, FILTER_VALIDATE_INT);
    $valor = $esEstado ? ($_POST['estado'] ?? null) : ($_POST['nota'] ?? null);
    if (!$id || $id < 1 || !is_string($valor) || ($esEstado ? !estado_valido($valor) : (trim($valor)==='' || mb_strlen($valor)>500))) {
        http_response_code(422); exit('Revisa el número de cita y los datos del formulario.');
    }
    $sql = $esEstado ? 'UPDATE citas SET estado=? WHERE id=?' : "UPDATE citas SET observaciones=CONCAT(COALESCE(observaciones,''),' ',?) WHERE id=?";
    $q = $conn->prepare($sql);
    $q->bind_param('si', $valor, $id);
    $q->execute();
    if ($q->affected_rows === 0) {
        http_response_code(404); exit('No se ha encontrado esa cita. Comprueba el número.');
    }
    header('Location: /panel.php', true, 303); exit;
}
$res = mysqli_query($conn, 'SELECT c.id, c.fecha, c.matricula, c.tipo, c.estado, c.observaciones, cl.nombre AS cliente
                            FROM citas c JOIN clientes cl ON cl.id = c.cliente_id
                            ORDER BY c.fecha');
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Panel de citas — Taller Moreno</title></head>
<body>
  <h2>Citas de la semana — bienvenido, <?php echo escapar($_SESSION['usuario']); ?></h2>
  <table border="1" cellpadding="6">
    <tr><th>N.º</th><th>Fecha</th><th>Cliente</th><th>Matrícula</th><th>Tipo</th><th>Precio</th><th>Estado</th><th>Observaciones</th></tr>
    <?php while ($fila = mysqli_fetch_assoc($res)) { ?>
    <tr>
      <td><?= (int)$fila['id'] ?></td>
      <td><?php echo escapar($fila['fecha']); ?></td>
      <td><?php echo escapar($fila['cliente']); ?></td>
      <td><?php echo escapar($fila['matricula']); ?></td>
      <td><?php echo escapar($fila['tipo']); ?></td>
      <td><?php echo calcular_precio($fila['tipo'], 60, 2); ?> EUR</td>
      <td><?php echo escapar($fila['estado']); ?></td>
      <td><?php echo escapar($fila['observaciones']); ?></td>
    </tr>
    <?php } ?>
  </table>

  <h3>Cambiar estado de una cita</h3>
  <form method="post" action="panel.php"><?= campo_token() ?>
    Cita nº: <input name="cita_id" size="4">
    Estado: <select name="estado"><option>pendiente</option><option>en_taller</option><option>listo</option><option>entregado</option></select>
    <button type="submit">Actualizar</button>
  </form>

  <h3>Añadir nota a una cita</h3>
  <form method="post" action="panel.php"><?= campo_token() ?>
    Cita nº: <input name="nota_id" size="4">
    Nota: <input name="nota" size="40">
    <button type="submit">Añadir nota</button>
  </form>

  <p><a href="subir.php">Subir foto del coche</a> · <a href="presupuesto.php">Ver presupuesto</a> · <a href="info.php">Estado del servidor</a></p>
<form method="post" action="salir.php"><?= campo_token() ?><button>Salir</button></form>
</body>
</html>
