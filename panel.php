<?php
require_once __DIR__.'/sesion.php';
exigir_personal();
require_once __DIR__.'/db.php';
require_once __DIR__.'/tarifas.php';
// El filtro viaja también como campo oculto en los formularios de la tabla,
// para que actualizar un estado o añadir una nota no te devuelva a la vista sin filtrar.
function filtro_desde(array $datos): array {
    $estado = $datos['estado_filtro'] ?? '';
    $periodo = $datos['periodo_filtro'] ?? '';
    if (!in_array($estado, ['', 'pendiente', 'en_taller', 'listo', 'entregado'], true)) $estado = '';
    if (!in_array($periodo, ['', 'semana', 'mes'], true)) $periodo = '';
    return [$estado, $periodo];
}
[$estadoFiltro, $periodoFiltro] = filtro_desde($_GET);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_formulario();
    [$estadoFiltro, $periodoFiltro] = filtro_desde($_POST);
    $destino = '/panel.php'.($estadoFiltro || $periodoFiltro ? '?'.http_build_query(['estado_filtro'=>$estadoFiltro,'periodo_filtro'=>$periodoFiltro]) : '');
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
    header('Location: '.$destino, true, 303); exit;
}
$condiciones = [];
$tipos = '';
$parametros = [];
if ($estadoFiltro !== '') { $condiciones[] = 'c.estado = ?'; $tipos .= 's'; $parametros[] = $estadoFiltro; }
if ($periodoFiltro === 'semana') {
    $condiciones[] = 'YEARWEEK(c.fecha, 3) = YEARWEEK(CURDATE(), 3)';
} elseif ($periodoFiltro === 'mes') {
    $condiciones[] = "DATE_FORMAT(c.fecha, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
}
$sqlCitas = 'SELECT c.id, c.fecha, c.matricula, c.tipo, c.estado, c.observaciones, cl.nombre AS cliente
             FROM citas c JOIN clientes cl ON cl.id = c.cliente_id'
            .($condiciones ? ' WHERE '.implode(' AND ', $condiciones) : '')
            .' ORDER BY c.fecha';
$q = $conn->prepare($sqlCitas);
if ($tipos) { $q->bind_param($tipos, ...$parametros); }
$q->execute();
$res = $q->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Panel de citas — Taller Moreno</title><link rel="stylesheet" href="/panel.css"></head>
<body>
<header class="cabecera"><span class="marca">Taller Moreno · Panel interno</span><span class="usuario">Sesión de <?php echo escapar($_SESSION['usuario']); ?></span></header>
<div class="envoltorio">
  <nav class="acciones-panel">
    <a href="subir.php">Subir foto del coche</a>
    <a href="presupuesto.php">Ver presupuesto</a>
    <a href="info.php">Estado del servidor</a>
    <form method="post" action="salir.php"><?= campo_token() ?><button>Salir</button></form>
  </nav>

  <h2>Citas</h2>
  <div class="tarjeta">
  <form class="linea" method="get" action="panel.php">
    <label>Estado
      <select name="estado_filtro">
        <option value="">Todas</option>
        <?php foreach (['pendiente'=>'Pendiente','en_taller'=>'En el taller','listo'=>'Lista','entregado'=>'Entregada'] as $valor=>$texto) { ?>
        <option value="<?= $valor ?>"<?= $estadoFiltro === $valor ? ' selected' : '' ?>><?= $texto ?></option>
        <?php } ?>
      </select>
    </label>
    <label>Periodo
      <select name="periodo_filtro">
        <option value="">General</option>
        <option value="semana"<?= $periodoFiltro === 'semana' ? ' selected' : '' ?>>Esta semana</option>
        <option value="mes"<?= $periodoFiltro === 'mes' ? ' selected' : '' ?>>Este mes</option>
      </select>
    </label>
    <button class="enviar" type="submit">Filtrar</button>
    <?php if ($estadoFiltro || $periodoFiltro) { ?><a class="boton" href="panel.php">Quitar filtro</a><?php } ?>
  </form>
  </div>

  <div class="tarjeta">
  <div class="tabla-envoltorio">
  <table>
    <thead><tr><th>N.º</th><th>Fecha</th><th>Cliente</th><th>Matrícula</th><th>Tipo</th><th>Precio</th><th>Estado</th><th>Observaciones</th></tr></thead>
    <tbody>
    <?php $hayFilas = false; while ($fila = $res->fetch_assoc()) { $hayFilas = true; ?>
    <tr>
      <td><?= (int)$fila['id'] ?></td>
      <td><?php echo escapar($fila['fecha']); ?></td>
      <td><?php echo escapar($fila['cliente']); ?></td>
      <td><?php echo escapar($fila['matricula']); ?></td>
      <td><?php echo escapar($fila['tipo']); ?></td>
      <td><?php echo number_format(calcular_precio($fila['tipo'], 60, 2), 2, ',', '.'); ?> €</td>
      <td><?php echo escapar($fila['estado']); ?></td>
      <td><?php echo escapar($fila['observaciones']); ?></td>
    </tr>
    <?php } if (!$hayFilas) { ?>
    <tr><td colspan="8">No hay citas con ese filtro.</td></tr>
    <?php } ?>
    </tbody>
  </table>
  </div>
  </div>

  <div class="tarjeta">
  <h3>Cambiar estado de una cita</h3>
  <form class="linea" method="post" action="panel.php"><?= campo_token() ?>
    <input type="hidden" name="estado_filtro" value="<?= escapar($estadoFiltro) ?>">
    <input type="hidden" name="periodo_filtro" value="<?= escapar($periodoFiltro) ?>">
    <label>Cita nº <input name="cita_id" size="4"></label>
    <label>Estado <select name="estado"><option>pendiente</option><option>en_taller</option><option>listo</option><option>entregado</option></select></label>
    <button class="enviar" type="submit">Actualizar</button>
  </form>
  </div>

  <div class="tarjeta">
  <h3>Añadir nota a una cita</h3>
  <form class="linea" method="post" action="panel.php"><?= campo_token() ?>
    <input type="hidden" name="estado_filtro" value="<?= escapar($estadoFiltro) ?>">
    <input type="hidden" name="periodo_filtro" value="<?= escapar($periodoFiltro) ?>">
    <label>Cita nº <input name="nota_id" size="4"></label>
    <label>Nota <input name="nota" size="40"></label>
    <button class="enviar" type="submit">Añadir nota</button>
  </form>
  </div>
</div>
<script src="/panel.js" defer></script>
</body>
</html>
