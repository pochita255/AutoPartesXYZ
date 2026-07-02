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

    // ¿La cuenta sigue bloqueada?
    if (!empty($usuario["bloqueado_hasta"]) && strtotime($usuario["bloqueado_hasta"]) > time()) {

        die("Cuenta bloqueada temporalmente. Intente nuevamente en 30 segundos.");

    }

    // Contraseña correcta
    if (password_verify($password, $usuario["password"])) {

        $stmt = $conexion->prepare("UPDATE usuarios SET intentos = 0, bloqueado_hasta = NULL WHERE id = ?");
        $stmt->bind_param("i", $usuario["id"]);
        $stmt->execute();

        $_SESSION["usuario"] = $usuario["id"];
        $_SESSION["ultimo_acceso"] = time();

        echo "Inicio de sesión correcto.";

    } else {

        $intentos = $usuario["intentos"] + 1;

        if ($intentos >= 5) {

            // Calcular fecha de bloqueo
            $bloqueadoHasta = date("Y-m-d H:i:s", strtotime("+30 seconds"));

            $stmt = $conexion->prepare("UPDATE usuarios SET intentos = ?, bloqueado_hasta = ? WHERE id = ?");
            $stmt->bind_param("isi", $intentos, $bloqueadoHasta, $usuario["id"]);
            $stmt->execute();

            echo "Cuenta bloqueada durante 30 segundos.";

        } else {

            $stmt = $conexion->prepare("UPDATE usuarios SET intentos = ? WHERE id = ?");
            $stmt->bind_param("ii", $intentos, $usuario["id"]);
            $stmt->execute();

            echo "Credenciales inválidas. Intento $intentos de 5.";

        }

    }

} else {

    echo "Credenciales inválidas.";

}

$conexion->close();
?>