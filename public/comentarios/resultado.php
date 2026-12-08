<?php

session_start();

// Sin Comentario en Sesión (Acceso Directo): Regresar al Formulario
if (empty($_SESSION['comentario'])) {
    header('Location: formulario.php');
    exit;
}

$comentario = $_SESSION['comentario'];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h1>Gracias por tu Comentario</h1>
    <div>
        <?= $comentario ?>
    </div>
    <p>
        <a href="formulario.php">Regresar al formulario</a>
    </p>
</body>
</html>
