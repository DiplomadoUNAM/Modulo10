<?php
session_start();

// Sin CURP y RFC en Sesión (Acceso Directo): Regresar al Formulario
if (empty($_SESSION['curp']) || empty($_SESSION['rfc'])) {
    header('Location: formulario.php');
    exit;
}

$curp = $_SESSION['curp'];
$rfc = $_SESSION['rfc'];

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h1>Registro de CURP y RFC Exitoso</h1>
    <ul>
        <li> CURP: <?= htmlspecialchars($curp, ENT_QUOTES, 'UTF-8') ?></li>
        <li> RFC: <?= htmlspecialchars($rfc, ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <p><a href="formulario.php">Volver al Formulario de Captura</a></p>
</body>
</html>
