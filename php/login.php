<?php
session_start();
include("conexion.php");

// Obtener datos
$correo = trim($_POST["correo"]);
$password = $_POST["password"];

// Buscar usuario
$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE correo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 1) {

    $usuario = $resultado->fetch_assoc();

    if (password_verify($password, $usuario["password"])) {

        $_SESSION["usuario"] = $usuario["id"];

        echo "Inicio de sesión correcto.";

    } else {

        echo "Credenciales inválidas.";

    }

} else {

    echo "Credenciales inválidas.";

}

$stmt->close();
$conexion->close();

?>