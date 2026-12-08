<?php
session_start();

// Sin Nombre, Correo y Edad en Sesión (Acceso Directo): Regresar al Formulario
if (empty($_SESSION['correoCorrecto']) || empty($_SESSION['claveCompleta'])) {
    header('Location: form.php');
    exit;
}

$correoCorrecto = $_SESSION['correoCorrecto'];
$claveCompleta = $_SESSION['claveCompleta'];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h1>Resultado</h1>
        <p> Correo Electrónico: <?= htmlspecialchars($correoCorrecto, ENT_QUOTES, 'UTF-8') ?></p>
        <p> Clave Númerica: <?= htmlspecialchars($claveCompleta, ENT_QUOTES, 'UTF-8') ?></p>
    <p><a href="form.php">Volver al Formulario</a></p>
</body>
</html>
