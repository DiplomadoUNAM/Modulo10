<?php

session_start();

// Recuperar el Mensaje:
$mensaje = $_SESSION['mensaje'] ?? '';

// Eliminar el Mensaje de la Sesión:
unset($_SESSION['mensaje']);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
</head>
<body>
    <h1>Restablecimiento de Contraseña</h1>
    <?php if ($mensaje !== ''): ?>
        <p>
            <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>
    <p>
        <a href="solicitar-restablecimiento.php">
            Regresar al Formulario
        </a>
    </p>
</body>
</html>
