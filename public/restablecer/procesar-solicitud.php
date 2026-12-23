<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

session_start();

// Comprobar que la Solicitud Llegue Mediante POST:
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: solicitar-restablecimiento.php');
    exit;
}

// Recibir y Validar el Correo Electrónico:
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

// Si el Correo NO es Válido, Regresar al Formulario:
if ($email === false || $email === null) {
    $_SESSION['mensaje'] = 'Ingresar un Correo Electrónico Válido';
    header('Location: solicitar-restablecimiento.php');
    exit;
}

// Inicializar la Conexión:
$pdo = null;

try {

    // Establecer la Conexión con PostgreSQL:
    $dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';

    $pdo = new PDO($dsn, 'postgres', 'Password123.', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Buscar la Cuenta Mediante el Correo Electrónico:
    $stmt = $pdo->prepare(
        "SELECT id_usuario, email
         FROM public.usuario
         WHERE email = :email
         LIMIT 1"
    );

    $stmt->execute(['email' => $email]);

    $usuario = $stmt->fetch();

    // Continuar Solamente si la Cuenta Existe:
    if ($usuario) {

        // Iniciar una Transacción:
        $pdo->beginTransaction();

        // Generar un Token Criptográficamente Seguro:
        $token = bin2hex(random_bytes(32));

        // Calcular el Hash del Token:
        $token_hash = hash('sha256', $token);

        // Eliminar cualquier Token Anterior de este Usuario:
        $stmt = $pdo->prepare(
            "DELETE FROM public.tokens_restablecimiento
             WHERE id_usuario = :id_usuario"
        );

        $stmt->execute([
            'id_usuario' => $usuario['id_usuario'],
        ]);

        // Guardar el Nuevo Token y Fecha de Creación:
        $stmt = $pdo->prepare(
            "INSERT INTO public.tokens_restablecimiento
                (id_usuario, token_hash)
             VALUES
                (:id_usuario, :token_hash)"
        );

        $stmt->execute([
            'id_usuario' => $usuario['id_usuario'],
            'token_hash' => $token_hash,
        ]);

        // Confirmar los Cambios en la Base de Datos:
        $pdo->commit();

        // Construir el Enlace para Restablecer la Contraseña:
        $enlace = 'http://localhost/public/restablecer/reset-password.php?token=' . urlencode($token);

        try {
            // Configurar PHPMailer:
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host = 'mailpit';
            $mail->Port = 1025;
            $mail->SMTPAuth = false;
            $mail->CharSet = 'UTF-8';

            $mail->setFrom('no-reply@modulo10.local', 'Modulo 10');
            $mail->addAddress($usuario['email']);

            $mail->isHTML(true);
            $mail->Subject = 'Restablecimiento de Contraseña';

            $mail->Body = '
                <h2>Restablecimiento de Contraseña</h2>
                <p>Hemos Recibido una Solicitud para Restablecer su Contraseña</p>
                <p>Para Continuar, Ingrese al Siguiente Enlace:</p>
                <p><a href="' . htmlspecialchars($enlace, ENT_QUOTES, 'UTF-8') . '">
                    Restablecer Contraseña
                </a></p>
                <p>Este Enlace tiene una Vigencia de 30 Minutos</p>
                <p>Si usted NO Solicitó este Cambio, puede Ignorar este Mensaje</p>
            ';

            $mail->AltBody = 'Para Restablecer su Contraseña, Visite: ' . $enlace;

            // Enviar el Correo:
            $mail->send();

        } catch (Throwable $e) {

            // Eliminar el Token si el Correo NO Pudo Enviarse:
            $stmt = $pdo->prepare(
                "DELETE FROM public.tokens_restablecimiento
                 WHERE id_usuario = :id_usuario
                   AND token_hash = :token_hash"
            );

            $stmt->execute([
                'id_usuario' => $usuario['id_usuario'],
                'token_hash' => $token_hash,
            ]);

            throw $e;
        }
    }

} catch (Throwable $e) {

    // Revertir la Transacción si Existe una Conexión Activa:
    if ($pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Registrar el Error sin Mostrarlo al Usuario:
    error_log('Error en el Restablecimiento de Contraseña: ' . $e->getMessage());
}

// Mostrar una Respuesta Genérica:
$_SESSION['mensaje'] = 'Si la Cuenta Existe en nuestro Dominio se le Enviará un Enlace para Restablecer su Contraseña';
header('Location: solicitar-restablecimiento.php');
exit;

?>