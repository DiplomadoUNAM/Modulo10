<?php

session_start();

$error  = $_SESSION['error']  ?? '';
$comentario = $_SESSION['comentario'] ?? '';

unset($_SESSION['error'],
    $_SESSION['comentario']);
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
    <h1>Comentarios</h1>

    <form action="procesar.php" method="post">
        <label for="comentario">Ingresa un Comentario:</label>
        <br>
        <textarea id="comentario" name="comentario" rows="6" cols="70"><?php echo htmlspecialchars($comentario, ENT_QUOTES, 'UTF-8') ?></textarea>
        <?php if (isset($error)): ?>
            <p class="error">
                <?php echo $error ?>
            </p>
        <?php endif; ?>
        <p>Se Permiten las Siguientes Etiquetas: &ltb&gt;&lt;i&gt;&lt;p&gt;&lt;br&gt;&lt;ul&gt;&lt;ol&gt;&lt;li&gt;</p>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>
