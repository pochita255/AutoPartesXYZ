<?php
session_start();

// Si no hay sesión activa
if (!isset($_SESSION["usuario"])) {
    header("Location: ../login.php");
    exit();
}

// Tiempo máximo de inactividad (15 min = 900 segundos)
$tiempoMax = 900;

// Si ya existe tiempo de último acceso
if (isset($_SESSION["ultimo_acceso"])) {

    $inactivo = time() - $_SESSION["ultimo_acceso"];

    if ($inactivo > $tiempoMax) {

        session_destroy();

        header("Location: ../login.php?mensaje=sesion_expirada");
        exit();

    }
}

// Actualizar tiempo de actividad
$_SESSION["ultimo_acceso"] = time();
?>