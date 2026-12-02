<?php
session_start();

// Sin Nombre, Correo y Edad en Sesión (Acceso Directo): Regresar al Formulario
if (empty($_SESSION['nombre']) || empty($_SESSION['correo']) || empty($_SESSION['edad'])) {
    header('Location: formulario.php');
    exit;
}

$nombre = $_SESSION['nombre'];
$correo = $_SESSION['correo'];
$edad   = $_SESSION['edad'];

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h1>Registro Exitoso</h1>
    <ul>
        <li> Email: <?= htmlspecialchars($correo, ENT_QUOTES, 'UTF-8') ?></li>
        <li> Edad: <?= htmlspecialchars($edad, ENT_QUOTES, 'UTF-8') ?></li>
        <li> Nombre: <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <p><a href="formulario.php">Regresar al Formulario</a></p>
</body>
</html>