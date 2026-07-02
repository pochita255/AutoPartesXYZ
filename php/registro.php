<?php
session_start();
include("conexion.php");

// Obtener los datos del formulario
$nombre = trim($_POST["nombre"]);
$correo = trim($_POST["correo"]);
$telefono = trim($_POST["telefono"]);
$direccion = trim($_POST["direccion"]);
$password = $_POST["password"];
$captcha = $_POST["captcha"];

// Validar nombre
if (strlen($nombre) > 100) {
    die("Nombre demasiado largo");
}

// Validar correo
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    die("Correo inválido");
}

// Validar contraseña
if (strlen($password) < 8) {
    die("La contraseña debe tener al menos 8 caracteres");
}

// Validar CAPTCHA
if ($captcha != $_SESSION["captcha"]) {
    die("CAPTCHA incorrecto.");
}

// Cifrar la contraseña
$passwordHash = password_hash($password, PASSWORD_BCRYPT);

// Guardar en la base de datos usando consultas preparadas
$stmt = $conexion->prepare("INSERT INTO usuarios (nombre, correo, telefono, direccion, password) VALUES (?, ?, ?, ?, ?)");

$stmt->bind_param(
    "sssss",
    $nombre,
    $correo,
    $telefono,
    $direccion,
    $passwordHash
);

if ($stmt->execute()) {
    echo "Usuario registrado correctamente.";
} else {
    echo "Error al registrar el usuario.";
}

$stmt->close();
$conexion->close();
?>