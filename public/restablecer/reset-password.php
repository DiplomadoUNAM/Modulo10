<?php

session_start();

// Recuperar el Mensaje de la Sesión:
$mensaje = $_SESSION['mensaje'] ?? '';
unset($_SESSION['mensaje']);

// Recibir el Token desde el Enlace:
$token = $_GET['token'] ?? '';

// Validar que el Token tenga 64 Caracteres:
if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
    die('El Token Proporcionado es Inválido');
}

// Calcular el Hash del Token:
$token_hash = hash('sha256', $token);

// Establecer la Conexión con PostgreSQL:
$dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';

try {
    $pdo = new PDO($dsn, 'postgres', 'Password123.', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Buscar el Token y Comprobar su Vigencia:
    $stmt = $pdo->prepare(
        "SELECT id_usuario
         FROM public.tokens_restablecimiento
         WHERE token_hash = :token_hash
           AND fecha_creacion >= CURRENT_TIMESTAMP - INTERVAL '30 minutes'
         LIMIT 1"
    );

    $stmt->execute([
        'token_hash' => $token_hash,
    ]);

    $registro = $stmt->fetch();

    // Comprobar si el Token Existe y Sigue Vigente:
    if (!$registro) {
        die('El Token Proporcionado es Inválido');
    }
} catch (PDOException $e) {
    error_log('Error al Validar el Token: ' . $e->getMessage());

    die('NO Fue Posible Validar el Token. Intenta Nuevamente');
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Contraseña</title>
</head>
<body>
    <h1>Restablecer Contraseña</h1>
    <?php if ($mensaje !== ''): ?>
        <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <p>La Nueva Contraseña Debe Cumplir con los siguientes Requisitos:</p>
    <ul>
        <li>Tener entre 8 y 24 Caracteres</li>
        <li>Incluir al menos una Letra Minúscula</li>
        <li>Incluir al menos una Letra Mayúscula</li>
        <li>Incluir al menos un Número</li>
        <li>Incluir al menos un Carácter Especial</li>
        <li>NO Contener Espacios</li>
    </ul>
    <form action="procesar-password.php" method="POST">
        <input
            type="hidden"
            name="token"
            value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>"
        >
        <label for="password">Nueva Contraseña:</label>
        <br>
        <input
            type="password"
            id="password"
            name="password"
            required
        >
        <br><br>
        <label for="confirmar_password">Confirmar Nueva Contraseña:</label>
        <br>
        <input
            type="password"
            id="confirmar_password"
            name="confirmar_password"
            required
        >
        <br><br>
        <button type="submit">Guardar Nueva Contraseña</button>
    </form>
</body>
</html>