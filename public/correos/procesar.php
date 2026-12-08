<?php

session_start();

// Solo se Acepta POST; Cualquier Otro Acceso Regresa al Formulario:
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

// Recuperar y Limpiar los Datos de Entrada:
$correo = trim($_POST['correo'] ?? '');
$clave = trim($_POST['clave'] ?? '');

// Validar los Datos de Entrada:
$correoValido = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
$claveValida = filter_input(INPUT_POST, 'clave', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 999999],
]);

// Inicializar el Arreglo de Errores:
$errores = [];

if ($correo === '') {
    $errores['correo'] = 'El Correo Electrónico es Obligatorio';
} elseif (!$correoValido) {
    $errores['correo'] = 'El Formato del Correo Electrónico NO es Válido';
}

if ($clave === '') {
    $errores['clave'] = 'La Clave es Obligatoria';
} elseif (!$claveValida) {
    $errores['clave'] = 'La Clave Debe Ser un Número entre 1 y 999999';
}

// Comprobar si Existe Algún Dato Inválido:
if (!empty($errores)) {
    $_SESSION['errores'] = $errores;
    $_SESSION['correo'] = $correo;
    $_SESSION['clave'] = $clave;
    header('Location: form.php');
    exit;
}

$correoCorrecto = strtolower($correo);

if (strlen($clave) > 0 && strlen($clave) <= 5) {
    $claveCompleta = str_pad($clave, 6, '0', STR_PAD_LEFT);
} else {
    $claveCompleta = $clave;
}

// Si TODOS los Datos son Válidos, Guardar la Información:
$_SESSION['correoCorrecto'] = $correoCorrecto;
$_SESSION['claveCompleta'] = $claveCompleta;
header('Location: resultado.php');
exit;
