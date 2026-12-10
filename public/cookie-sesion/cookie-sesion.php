<?php

session_start();

$variablesSesion = ini_get_all('session');

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variables de Sesión</title>
</head>
<body>
    <h1>Variables que Controlan la Cookie de Sesión</h1>
    <table border="1">
        <tr>
            <th>Parámetro</th>
            <th>Valor Actual</th>
        </tr>
        <?php foreach($variablesSesion as $key => $value): ?>
            <?php if(str_starts_with($key, 'session.use_') || str_starts_with($key, 'session.cookie') || str_starts_with($key, 'session.gc_maxlifetime')): ?>
                <tr>
                    <td><?php echo htmlspecialchars($key); ?></td>
                    <td><?php echo var_dump($value['local_value']); ?></td>
                </tr>
            <?php endif; ?>
        <?php endforeach; ?>
    </table>
</body>
</html>
