<?php

session_start();

$errores  = $_SESSION['errores']  ?? [];
$correo = $_SESSION['correo'] ?? '';
$clave   = $_SESSION['clave'] ?? '';

unset($_SESSION['errores'],
        $_SESSION['correo'],
        $_SESSION['clave']);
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
    <h1>Formulario</h1>
    <form action="procesar.php" method="post">
        <label for="correo">Correo Electrónico:</label>
        <input type="email" id="correo" name="correo"
               value="<?php echo htmlspecialchars($correo, ENT_QUOTES, 'UTF-8') ?>">
         <?php if (isset($errores['correo'])): ?>
            <p class="error">
                <?php echo htmlspecialchars($errores['correo'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>
        <br>
        <label for="clave">Clave Numérica:</label>
        <input type="text" id="clave" name="clave"
               value="<?php echo htmlspecialchars($clave, ENT_QUOTES, 'UTF-8') ?>">
         <?php if (isset($errores['clave'])): ?>
            <p class="error">
                <?php echo htmlspecialchars($errores['clave'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>
        <br>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>
