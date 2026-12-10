<?php
// Ejecutar como root en la VM. Las claves de ejemplo del original no se importan.
$c = new mysqli('localhost','root','','tallermoreno');
$c->set_charset('utf8mb4');
$c->query('ALTER TABLE personal MODIFY password VARCHAR(255) NOT NULL');
foreach (['jefe'=>'Antonio Moreno','mecanico'=>'Sonia Gil'] as $rol=>$nombre) {
    $email=$rol.'@tallermoreno.es';
    $hash=password_hash(trim(file_get_contents('/root/taller-claves/'.$rol)), PASSWORD_DEFAULT);
    $q=$c->prepare('INSERT INTO personal(nombre,email,password) VALUES(?,?,?) ON DUPLICATE KEY UPDATE password=VALUES(password)');
    $q->bind_param('sss',$nombre,$email,$hash); $q->execute();
}

