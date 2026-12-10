<?php
declare(strict_types=1);
require_once __DIR__.'/reglas.php';
session_set_cookie_params(['path'=>'/','httponly'=>true,'secure'=>true,'samesite'=>'Strict']);
ini_set('session.use_strict_mode','1');
ini_set('session.use_only_cookies','1');
session_name('TALLERPERSONAL');
session_start();
header('Cache-Control: no-store');
function exigir_personal(): void {
    if (empty($_SESSION['usuario_id'])) {header('Location: /login.php',true,303); exit;}
}
function campo_token(): string {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';
}
function verificar_formulario(): void {
    $token=$_POST['csrf'] ?? null;
    if (!is_string($token) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'],$token)) {
        http_response_code(403); exit('Formulario no válido.');
    }
}

