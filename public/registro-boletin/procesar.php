<?php
session_start();

// Solo se Acepta POST; Cualquier Otro Acceso Regresa al Formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulario.php');
    exit;
}

// Recuperar y Limpiar los Datos de Entrada.
$nombre = trim($_POST['nombre'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$edad = trim($_POST['edad'] ?? '');

// Validar los Datos de Entrada.
$nombreValido = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_SPECIAL_CHARS);
$correoValido = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
$edadValida = filter_input(INPUT_POST, 'edad', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 18, 'max_range' => 99,],
]);

// Inicializar el Arreglo de Errores.
$errores = [];

if ($nombre === '') {
    $errores['nombre'] = 'El Nombre es Obligatorio';
} elseif ($nombreValido === false) {
    $errores['nombre'] = 'El Nombre Solo Puede Contener Letras y Espacios';
}

if ($correo === '') {
    $errores['correo'] = 'El Correo Electrónico es Obligatorio';
} elseif ($correoValido === false) {
    $errores['correo'] = 'El Formato del Correo Electrónico NO es Válido';
}

if ($edad === '') {
    $errores['edad'] = 'La Edad es Obligatoria';
} elseif ($edadValida === false) {
    $errores['edad'] = 'La Edad Debe Ser Mayor a 17 y Menor a 100';
}

// Comprobar si Existe Algún Dato Inválido.
if (!empty($errores)) {
    $_SESSION['errores'] = $errores;
    $_SESSION['nombre'] = $nombre;
    $_SESSION['correo'] = $correo;
    $_SESSION['edad'] = $edad;
    header('Location: formulario.php');
    exit;
}

// Si TODOS los Datos son Válidos, Guardar la Información.
$_SESSION['nombre'] = $nombre;
$_SESSION['correo'] = $correo;
$_SESSION['edad'] = $edad;
header('Location: resultado.php');
exit;