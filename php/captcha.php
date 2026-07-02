<?php
session_start();

// Generar dos números aleatorios
$num1 = rand(1, 10);
$num2 = rand(1, 10);

// Guardar la respuesta correcta
$_SESSION["captcha"] = $num1 + $num2;
?>