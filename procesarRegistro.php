<?php

$usuario = trim($_POST['usuario']);
$correo = trim($_POST['correo']);
$password = trim($_POST['password']);
$captcha = $_POST['captcha'];

if(empty($usuario)){
die("Usuario obligatorio");
}

if(!filter_var(
$correo,
FILTER_VALIDATE_EMAIL
)){
die("Correo inválido");
}

if(strlen($password)<8){
die("Contraseña muy corta");
}

if($captcha != 9){
die("Verificación humana incorrecta");
}

echo "Registro exitoso";
?>