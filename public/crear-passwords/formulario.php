<?php

session_start();

$errores  = $_SESSION['errores']  ?? [];

unset($_SESSION['errores']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
    <style>
        label {
            display: block;
        }
        input {
            width: 150px;
            margin-bottom: 15px;
        }
        .error {
            color: red;
            margin-top: 0;
            margin-bottom: 15px;
        }
        button {
            margin-top: 0;
        }
    </style>
</head>
<body>
    <h1>Formulario para Crear Contraseñas</h1>
    <form action="procesar.php" method="post">
        <label for="passwd1">Crea tu Contraseña:</label>
        <input type="password" id="passwd1" name="passwd1">
        <?php if (isset($errores['passwd1'])): ?>
            <p class="error">
                <?php echo htmlspecialchars($errores['passwd1'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>
        <br>
        <label for="passwd2">Confirma tu Contraseña:</label>
        <input type="password" id="passwd2" name="passwd2">
        <?php if (isset($errores['passwd2'])): ?>
            <p class="error">
                <?php echo htmlspecialchars($errores['passwd2'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>
        <br>
        <h4>Ayuda: La Contraseña debe Contener:</h4>
        <ul>
            <li>Al menos una Letra Minúscula</li>
            <li>Al menos una Letra Mayúscula</li>
            <li>Al menos un Número</li>
            <li>Al menos un Carácter Especial</li>
            <li>NO debe Contener Espacios en Blanco ni Saltos de Línea</li>
            <li>Debe Tener una Longitud Mínima de 8 y 24 Caracteres como Máximo</li>
        </ul>
        <br>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>
