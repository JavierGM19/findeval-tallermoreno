<?php
require_once __DIR__.'/sesion.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {http_response_code(405); header('Allow: POST'); exit;}
verificar_formulario();
$_SESSION = [];
setcookie(session_name(), '', ['expires'=>1,'path'=>'/','secure'=>true,'httponly'=>true,'samesite'=>'Strict']);
session_destroy();
header('Location: /login.php', true, 303);

