<?php
include("php/captcha.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - AutoPartes XYZ</title>
</head>

<body>

    <h2>Registro de Usuario</h2>

    <form action="php/registro.php" method="POST">

        <input
            type="text"
            name="nombre"
            placeholder="Nombre"
            required>

        <br><br>

        <input
            type="email"
            name="correo"
            placeholder="Correo"
            required>

        <br><br>

        <input
            type="text"
            name="telefono"
            placeholder="Teléfono"
            required>

        <br><br>

        <input
            type="text"
            name="direccion"
            placeholder="Dirección"
            required>

        <br><br>

        <input
            type="password"
            name="password"
            placeholder="Contraseña"
            required>

        <br><br>

        <label>
            ¿Cuánto es <?php echo $num1; ?> + <?php echo $num2; ?>?
        </label>

        <br>

        <input
            type="number"
            name="captcha"
            required>

        <br><br>

        <button type="submit">
            Registrarse
        </button>

    </form>

</body>

</html>