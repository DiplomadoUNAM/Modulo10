<?php

session_start();

# Recuperar Mensajes después de una Redirección:
$mensaje_error = $_SESSION['registro_error'] ?? '';
$mensaje_exito = $_SESSION['registro_exito'] ?? '';

unset($_SESSION['registro_error'], $_SESSION['registro_exito']);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Registro de Nuevos Usuarios</title>
    <style>
        .mensaje-error {
            color: red;
            margin-top: 0;
            margin-bottom: 15px;
        }
        .mensaje-exito {
            color: green;
            margin-top: 0;
            margin-bottom: 15px;
        }
        label {
            display: block;
        }
        button {
            margin-top: 0;
        }
    </style>
</head>
<body>
    <h1>Registro de Nuevos Usuarios</h1>
    <?php if ($mensaje_error): ?>
        <p class="mensaje-error">
            <?php echo htmlspecialchars($mensaje_error, ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endif; ?>
    <?php if ($mensaje_exito): ?>
        <p class="mensaje-exito">
            <?php echo htmlspecialchars($mensaje_exito, ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endif; ?>
    <form method="post" action="./registrar-usuario.php">
        <p>
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre"
                   maxlength="40" required>
        </p>
        <p>
            <label for="apellidos">Apellidos:</label>
            <input type="text" id="apellidos" name="apellidos"
                   maxlength="40" required>
        </p>
        <p>
            <label for="email">Correo:</label>
            <input type="email" id="email" name="email"
                   maxlength="200" required>
        </p>
        <p>
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password"
                   required>
        </p>
        <p>
            <label for="confirmar_password">Confirmar Contraseña:</label>
            <input type="password" id="confirmar_password"
                   name="confirmar_password" required>
        </p>
        <p>
            <button type="submit">Registrar</button>
            <button type="reset">Cancelar</button>
        </p>
    </form>
    <p>
        <a href="./login-form.php">Regresar al Inicio de Sesión</a>
    </p>
</body>
</html>
