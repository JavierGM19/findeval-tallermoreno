<?php
require_once __DIR__.'/sesion.php';
require_once __DIR__.'/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_formulario();
    $email = trim((string) ($_POST['email'] ?? ''));
    $clave = (string) ($_POST['password'] ?? '');
    $q = $conn->prepare('SELECT id,nombre,password FROM personal WHERE email=?');
    $q->bind_param('s', $email);
    $q->execute();
    $fila = $q->get_result()->fetch_assoc();
    if ($fila && password_verify($clave, $fila['password'])) {
        session_regenerate_id(true);
        $_SESSION = ['usuario'=>$fila['nombre'], 'usuario_id'=>(int)$fila['id']];
        header('Location: /panel.php', true, 303); exit;
    }
    http_response_code(401); $error = 'Credenciales incorrectas';
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Acceso al taller</title><link rel="stylesheet" href="/panel.css"></head><body>
<div class="login-tarjeta">
<h1>Acceso del personal</h1>
<?php if ($error) { ?><p class="error"><?= escapar($error) ?></p><?php } ?>
<form method="post"><?= campo_token() ?>
<label>Correo <input name="email" type="email" required></label>
<label>Contraseña <input type="password" name="password" required></label>
<button class="enviar">Entrar</button></form>
</div></body></html>

