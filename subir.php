<?php
require_once __DIR__.'/sesion.php';
exigir_personal();
require_once __DIR__.'/config.php';
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_formulario();
    $foto = $_FILES['foto'] ?? [];
    $tmp = $foto['tmp_name'] ?? '';
    if (($foto['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($tmp) || filesize($tmp) > 2097152) {
        http_response_code(422); $mensaje = 'Elige una imagen de hasta 2 MB.';
    } else {
        $dim = @getimagesize($tmp);
        if (!$dim || !in_array($dim[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true) || $dim[0]*$dim[1] > 6000000) {
            http_response_code(422); $mensaje = 'Formato o dimensiones no admitidos.';
        } else {
            $im = @imagecreatefromstring(file_get_contents($tmp));
            if (!$im) { http_response_code(422); $mensaje = 'Imagen no válida.'; }
            else {
                $id=bin2hex(random_bytes(16));
                if (!imagejpeg($im, RUTA_UPLOADS.'/'.$id.'.jpg', 85)) { throw new RuntimeException('No se pudo guardar la foto'); }
                http_response_code(201); $mensaje='Foto guardada. Referencia '.$id;
            }
        }
    }
}
?>
<!doctype html><html lang="es"><meta charset="utf-8"><title>Fotos del taller</title><h1>Guardar foto</h1>
<p><?= escapar($mensaje) ?></p><form method="post" enctype="multipart/form-data"><?= campo_token() ?>
<label>Foto del vehículo <input name="foto" type="file" accept="image/jpeg,image/png" required></label>
<button>Guardar</button></form><a href="/panel.php">Volver a citas</a></html>

