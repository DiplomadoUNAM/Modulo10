<?php

session_start();
$errores  = $_SESSION['errores']  ?? '';
$nombre = $_SESSION['nombre'] ?? '';
$correo = $_SESSION['correo'] ?? '';
$edad   = $_SESSION['edad'] ?? '';

unset($_SESSION['errores'],
        $_SESSION['nombre'],
        $_SESSION['correo'],
        $_SESSION['edad']);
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
    <h1>Formulario de Registro al Boletín</h1>
    <h3>Solo para Mayores de 18 Años</h3>

    <form action="procesar.php" method="post">
        <label for="nombre">Nombre Completo:</label>
        <input type="text" id="nombre" name="nombre"
               value="<?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>">
         <?php if (isset($errores['nombre'])): ?>
            <p class="error">
                <?php echo htmlspecialchars($errores['nombre'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>
        <br>
        <label for="correo">Dirección de Correo Electrónico:</label>
        <input type="email" id="correo" name="correo"
               value="<?php echo htmlspecialchars($correo, ENT_QUOTES, 'UTF-8') ?>">
         <?php if (isset($errores['correo'])): ?>
            <p class="error">
                <?php echo htmlspecialchars($errores['correo'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>
        <br>
        <label for="edad">Edad:</label>
        <input type="number" id="edad" name="edad"
               value="<?php echo htmlspecialchars($edad, ENT_QUOTES, 'UTF-8') ?>">
         <?php if (isset($errores['edad'])): ?>
            <p class="error">
                <?php echo htmlspecialchars($errores['edad'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>
        <br>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>