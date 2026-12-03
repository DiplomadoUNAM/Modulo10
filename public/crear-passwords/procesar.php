<?php

session_start();

// Solo se acepta POST; cualquier otro acceso regresa al formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulario.php');
    exit;
}

// Recupero los Datos de Entrada:
$passwd1 = $_POST['passwd1'] ?? '';
$passwd2 = $_POST['passwd2'] ?? '';

// Inicializar el Arreglo de Errores.
$errores = [];

// Expresión Regular de una Contraseña Válida.
$regexNewPassword = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s])[^\s]{8,24}$/';

// Validar que la Contraseña NO venga Vacía y Cumpla las Reglas:
if ($passwd1 === '') {
    $errores['passwd1'] = "La Nueva Contraseña es Obligatoria";
}elseif (preg_match($regexNewPassword, $passwd1) !== 1) {
    $errores['passwd1'] = "La Contraseña NO Cumple las Reglas";
}

// Validar que la Confirmación de Contraseña NO venga Vacía y Coincida:
if($passwd2 === '') {
    $errores['passwd2'] = "La Confirmación de Contraseña es Obligatoria";
}elseif ($passwd1 !== '' && $passwd1 !== $passwd2) {
    $errores['passwd2'] = "La Contraseña y su Confirmación NO Coinciden";
}

// Si Existen Errores, Regresar al Formulario
if (!empty($errores)) {
    $_SESSION['errores'] = $errores;
    unset($_SESSION['password_creado']);
    header('Location: formulario.php');
    exit;
}

// Confirmar la Creación de la Contraseña.
$_SESSION['password_creado'] = true;
header('Location: resultado.php');
exit;
