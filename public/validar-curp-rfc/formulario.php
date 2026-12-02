<?php

session_start();

$errores  = $_SESSION['errores']  ?? [];
$curp = $_SESSION['curp'] ?? '';
$rfc = $_SESSION['rfc'] ?? '';

unset($_SESSION['errores'],
    $_SESSION['curp'],
    $_SESSION['rfc']);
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
    <h1>Formulario de Registro con CURP y RFC</h1>

    <form action="procesar.php" method="post">
        <label for="curp">CURP:</label>
        <input type="text" id="curp" name="curp"
               value="<?php echo htmlspecialchars($curp, ENT_QUOTES, 'UTF-8') ?>">
        <?php if (isset($errores['curp'])): ?>
            <p class="error">
                <?php echo htmlspecialchars($errores['curp'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>
        <br>
        <label for="rfc">RFC:</label>
        <input type="text" id="rfc" name="rfc"
               value="<?php echo htmlspecialchars($rfc, ENT_QUOTES, 'UTF-8') ?>">
        <?php if (isset($errores['rfc'])): ?>
            <p class="error">
                <?php echo htmlspecialchars($errores['rfc'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>
        <br>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>
