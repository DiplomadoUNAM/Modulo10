<?php

// Incluir el Archivo de Procesamiento
require_once __DIR__ . '/procesar.php';

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Validación de Correos Electrónicos</title>
</head>
<body>
    <h1>Limpiar Correos</h1>
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Correo Original</th>
                <th>Correo Limpio</th>
                <th>Correo Válido</th>
                <th>Estatus</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($procesados as $registro): ?>
                <tr>
                    <td><?php echo htmlspecialchars($registro['original']); ?></td>
                    <td><?php echo htmlspecialchars($registro['limpio']); ?></td>
                    <td><?php echo htmlspecialchars($registro['valido'] === false ? 'No' : $registro['valido']); ?></td>
                    <td><?php echo htmlspecialchars($registro['estatus']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>