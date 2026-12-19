<?php

session_start();

# 1) Comprobar que la Solicitud se haya Enviado mediante POST:
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registro-form.php', true, 303);
    exit;
}

# 2) Recuperar los Datos Enviados por el Formulario:
$nombre_recibido = trim($_POST['nombre'] ?? '');
$apellidos_recibidos = trim($_POST['apellidos'] ?? '');
$email_recibido = trim($_POST['email'] ?? '');
$password_recibido = $_POST['password'] ?? '';
$confirmar_password = $_POST['confirmar_password'] ?? '';

# 3) Validar que Todos los Campos sean Obligatorios:
if (
    $nombre_recibido === '' ||
    $apellidos_recibidos === '' ||
    $email_recibido === '' ||
    $password_recibido === '' ||
    $confirmar_password === ''
) {
    $_SESSION['registro_error'] = 'Todos los Campos son Obligatorios';
    header('Location: registro-form.php', true, 303);
    exit;
}

# 4) Validar la Longitud de Nombre y Apellidos:
if (
    mb_strlen($nombre_recibido) > 40 ||
    mb_strlen($apellidos_recibidos) > 40
) {
    $_SESSION['registro_error'] = 'El Nombre y Apellidos NO Deben Exceder 40 Caracteres';
    header('Location: registro-form.php', true, 303);
    exit;
}

# 5) Validar la Longitud y Formato del Correo Electrónico:
if (mb_strlen($email_recibido) > 200) {
    $_SESSION['registro_error'] = 'El Correo Electrónico NO Debe Exceder 200 Caracteres';
    header('Location: registro-form.php', true, 303);
    exit;
}
if (filter_var($email_recibido, FILTER_VALIDATE_EMAIL) === false) {
    $_SESSION['registro_error'] = 'El Formato del Correo Electrónico NO es Válido';
    header('Location: registro-form.php', true, 303);
    exit;
}

# 6) Comprobar que las Contraseñas Coincidan:
if ($password_recibido !== $confirmar_password) {
    $_SESSION['registro_error'] = 'Las Contraseñas NO Coinciden';
    header('Location: registro-form.php', true, 303);
    exit;
}

# 7) Establecer la Conexión con PostgreSQL:
$dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';

try {
    $pdo = new PDO($dsn, 'postgres', 'Password123.', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    # 8) Comprobar si el Correo Electrónico Ya Está Registrado:
    $stmt = $pdo->prepare(
        "SELECT id_usuario FROM usuario WHERE email = :email LIMIT 1"
    );

    $stmt->execute(['email' => $email_recibido]);

    if ($stmt->fetch()) {
        $_SESSION['registro_error'] = 'Correo Electrónico YA Registrado';
        header('Location: registro-form.php', true, 303);
        exit;
    }

} catch (PDOException $e) {
    $_SESSION['registro_error'] = 'NO fue posible Completar el Registro. Intenta Nuevamente';
    header('Location: registro-form.php', true, 303);
    exit;
}

# 9) Generar el Hash de la Contraseña:
$password_hash = password_hash($password_recibido, PASSWORD_DEFAULT);

# 10) Insertar el Nuevo Usuario:
try {
    $stmt = $pdo->prepare(
        "INSERT INTO usuario (nombre, apellidos, email, passwd)
         VALUES (:nombre, :apellidos, :email, :passwd)"
    );

    $stmt->execute([
        'nombre'    => $nombre_recibido,
        'apellidos' => $apellidos_recibidos,
        'email'     => $email_recibido,
        'passwd'    => $password_hash,
    ]);

    # 11) Informar que el Registro fue Exitoso:
    $_SESSION['registro_exito'] = 'El Usuario se Registró Correctamente';
    header('Location: registro-form.php', true, 303);
    exit;

} catch (PDOException $e) {
    # SQLSTATE 23505: violación de una restricción UNIQUE en PostgreSQL
    if ($e->getCode() === '23505') {
        $_SESSION['registro_error'] = 'El Correo Electrónico YA Está Registrado';
    } else {
        $_SESSION['registro_error'] = 'NO Fue Posible Completar el Registro';
    }
    header('Location: registro-form.php', true, 303);
    exit;
}
