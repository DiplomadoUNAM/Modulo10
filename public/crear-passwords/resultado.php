<?php
session_start();

// Sin la Bandera 'password_creado' en Sesión (Acceso Directo): Regresar al Formulario
if (empty($_SESSION['password_creado'])) {
    header('Location: formulario.php');
    exit;
}

// Consumir la Bandera para Evitar Reutilizar el Resultado.
unset($_SESSION['password_creado']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h1>Creación de Contraseña Exitosa</h1>
    <p>La Contraseña se Creó Correctamente.</p>
    <p><a href="formulario.php">Volver al Formulario de Captura</a></p>
</body>
</html>
