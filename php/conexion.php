<?php

$conexion = new mysqli(
"localhost",
"root",
"",
"autopartes"
);

if($conexion->connect_error){

die("Error de conexión");

}

?>