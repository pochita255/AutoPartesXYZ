<?php
$nombre=trim($_POST["nombre"]);

if(strlen($nombre)>100){

die("Nombre demasiado largo");

}

if(!filter_var($correo,FILTER_VALIDATE_EMAIL)){

die("Correo inválido");

}

if(strlen($password)<8){

die("Contraseña insegura");

}