<?php

session_start();

// Comprobar que la Solicitud Llegue Mediante POST:
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['mensaje'] = 'Solicitud No Válida';
    header('Location: resultado.php');
    exit;
}

// Recuperar los Datos Enviados por el Formulario:
$token = $_POST['token'] ?? '';
$password_recibido = $_POST['password'] ?? '';
$confirmar_password = $_POST['confirmar_password'] ?? '';

// Validar que Todos los Campos sean Obligatorios:
if (
    $token === '' ||
    $password_recibido === '' ||
    $confirmar_password === ''
) {
    $_SESSION['mensaje'] = 'Todos los Campos son Obligatorios';
    header('Location: resultado.php');
    exit;
}

// Validar el Formato del Token:
if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
    $_SESSION['mensaje'] = 'El Token Proporcionado es Inválido';
    header('Location: resultado.php');
    exit;
}

// Comprobar que las Contraseñas Coincidan:
if ($password_recibido !== $confirmar_password) {
    $_SESSION['mensaje'] = 'Las Contraseñas NO Coinciden';
    header('Location: reset-password.php?token=' . urlencode($token));
    exit;
}

// Definir las Reglas de Seguridad de la Contraseña:
$regexNewPassword = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s])[^\s]{8,24}$/';

// Validar que la Nueva Contraseña Cumpla las Reglas:
if (preg_match($regexNewPassword, $password_recibido) !== 1) {
    $_SESSION['mensaje'] = 'La Contraseña NO Cumple las Reglas de Seguridad';
    header('Location: reset-password.php?token=' . urlencode($token));
    exit;
}

// Calcular el Hash del Token:
$token_hash = hash('sha256', $token);

// Establecer la Conexión con PostgreSQL:
$dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';

$pdo = null;

try {
    $pdo = new PDO($dsn, 'postgres', 'Password123.', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Iniciar una Transacción:
    $pdo->beginTransaction();

    // Buscar el Token y Comprobar su Vigencia:
    $stmt = $pdo->prepare(
        "SELECT id_usuario
         FROM public.tokens_restablecimiento
         WHERE token_hash = :token_hash
           AND fecha_creacion >= CURRENT_TIMESTAMP - INTERVAL '30 minutes'
         LIMIT 1
         FOR UPDATE"
    );

    $stmt->execute([
        'token_hash' => $token_hash,
    ]);

    $registro = $stmt->fetch();

    // Comprobar si el Token Existe y Sigue Vigente:
    if (!$registro) {
        $pdo->rollBack();

        $_SESSION['mensaje'] = 'El Token Proporcionado es Inválido';
        header('Location: resultado.php');
        exit;
    }

    // Generar el Hash de la Nueva Contraseña:
    $password_hash = password_hash(
        $password_recibido,
        PASSWORD_DEFAULT
    );

    // Actualizar la Contraseña e Incrementar la Versión de Sesión:
    $stmt = $pdo->prepare(
        "UPDATE public.usuario
         SET passwd = :passwd,
             updated_at = CURRENT_TIMESTAMP,
             version_sesion = version_sesion + 1
         WHERE id_usuario = :id_usuario"
    );

    $stmt->execute([
        'passwd' => $password_hash,
        'id_usuario' => $registro['id_usuario'],
    ]);

    // Eliminar el Token Utilizado:
    $stmt = $pdo->prepare(
        "DELETE FROM public.tokens_restablecimiento
         WHERE token_hash = :token_hash"
    );

    $stmt->execute([
        'token_hash' => $token_hash,
    ]);

    // Confirmar los Cambios en la Base de Datos:
    $pdo->commit();

    // Invalidar la Sesión Actual:
    $_SESSION = [];

    // Generar un Nuevo Identificador de Sesión:
    session_regenerate_id(true);

    // Informar que la Contraseña fue Restablecida:
    $_SESSION['mensaje'] = 'Su Contraseña ha sido Restablecida Exitosamente';
    header('Location: resultado.php');
    exit;

} catch (Throwable $e) {
    // Revertir los Cambios si Existe una Transacción Activa:
    if ($pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Registrar el Error:
    error_log('Error al Restablecer la Contraseña: ' . $e->getMessage());
    $_SESSION['mensaje'] = 'No Fue Posible Restablecer la Contraseña. Intenta Nuevamente';
    header('Location: resultado.php');
    exit;
}

?>