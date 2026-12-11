<?php

session_start();

# 1) Verificar que Exista una Autenticación Pendiente:
if (
    !isset($_SESSION['2fa_pendiente']) ||
    $_SESSION['2fa_pendiente'] !== true ||
    !isset($_SESSION['id_usuario_pendiente'])
) {
    header('Location: ./login-form.php');
    exit;
}

# 2) Cuando NO se Invoca por POST, Mostrar el Formulario:
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Continúa para mostrar el formulario:
} else {
    # 3) Recibir y Validar el Código TOTP:
    $codigo = trim($_POST['codigo_totp'] ?? '');

    if (!preg_match('/^[0-9]{6}$/', $codigo)) {
        $error = 'Debes Ingresar un Código Válido de 6 Dígitos';
    } else {
        # 4) Establecer la Conexión:
        $dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';

        $pdo = new PDO($dsn, 'postgres', 'Password123.', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        # 5) Consultar el Secreto TOTP del Usuario:
        $stmt = $pdo->prepare(
            'SELECT secret_usuario, "2fa_enabled" FROM usuario WHERE id_usuario = :id_usuario LIMIT 1'
        );
        $stmt->execute(['id_usuario' => $_SESSION['id_usuario_pendiente']]);

        $registro_usuario = $stmt->fetch();

        # 6) Verificar que el Usuario Exista y Tenga 2FA Habilitado
        if (
            !$registro_usuario ||
            !$registro_usuario['2fa_enabled'] ||
            empty($registro_usuario['secret_usuario'])
        ) {
            $_SESSION = [];
            session_destroy();
            header('Location: ./login-form.php');
            exit;
        }

        # 7) Validar el Código mediante Google2FA
        require_once __DIR__ . '/../../vendor/autoload.php';

        $google2fa = new PragmaRX\Google2FA\Google2FA();

        $validacion = $google2fa->verifyKey($registro_usuario['secret_usuario'], $codigo);

        if ($validacion) {
            # 8) Completar la Autenticación:
            $id_usuario = $_SESSION['id_usuario_pendiente'];
            session_regenerate_id(true);
            unset(
                $_SESSION['2fa_pendiente'],
                $_SESSION['id_usuario_pendiente']
            );
            $_SESSION['id_usuario'] = $id_usuario;
            $_SESSION['autenticado'] = true;
            header('Location: ./dashboard.php');
            exit;
        } else {
            $error = 'El Código de Verificación es Incorrecto o Ha Expirado';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificación de 2 Pasos</title>
</head>
<body>
    <h1>Verificación de 2 Pasos</h1>
    <p>Ingresa el Código de 6 Dígitos</p>
    <?php if (!empty($error)): ?>
        <p style="color: red;">
            <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endif; ?>
    <form method="post" action="./verificar-2fa.php">
        <p>
            <label for="codigo_totp">Código de Verificación:</label>
            <br>
            <input
                type="text"
                id="codigo_totp"
                name="codigo_totp"
                inputmode="numeric"
                pattern="[0-9]{6}"
                maxlength="6"
                required
            >
        </p>
        <button type="submit">Verificar Código</button>
    </form>
</body>
</html>