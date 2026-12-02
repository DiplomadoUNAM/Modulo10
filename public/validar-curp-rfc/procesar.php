<?php
session_start();

// Solo se Acepta POST; Cualquier Otro Acceso Regresa al Formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulario.php');
    exit;
}

// Recuperar y Limpiar los Datos de Entrada.
$curp = trim($_POST['curp'] ?? '');
$rfc = trim($_POST['rfc'] ?? '');

// Expresión Regular de la CURP.
$regexCurp = '/^[A-Z][AEIOUX][A-Z]{2}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])[HM](AS|BC|BS|CC|CL|CM|CS|CH|DF|DG|GT|GR|HG|JC|MC|MN|MS|NT|NL|OC|PL|QT|QR|SP|SL|SR|TC|TS|TL|VZ|YN|ZS|NE)[B-DF-HJ-NP-TV-Z]{3}[A-Z\d]\d$/i';

// Expresiones Regulares del RFC de Persona Física y Moral:

// Persona Física sin Homoclave (10 Caracteres).
$regexRfcFisicaSinHomoclave = '/^[A-ZÑ&]{4}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])$/i';

// Persona Física con Homoclave (13 Caracteres).
$regexRfcFisicaConHomoclave = '/^[A-ZÑ&]{4}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])[A-Z0-9]{3}$/i';

// Persona Moral sin Homoclave (9 Caracteres).
$regexRfcMoralSinHomoclave = '/^[A-ZÑ&]{3}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])$/i';

// Persona Moral con Homoclave (12 Caracteres).
$regexRfcMoralConHomoclave = '/^[A-ZÑ&]{3}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])[A-Z0-9]{3}$/i';

// Validar la CURP.
$curpValida = preg_match($regexCurp, $curp) === 1;

// Validar las Opciones del RFC.
$rfcFisicaSinHomoclaveValido = preg_match($regexRfcFisicaSinHomoclave, $rfc) === 1;
$rfcFisicaConHomoclaveValido = preg_match($regexRfcFisicaConHomoclave, $rfc) === 1;
$rfcMoralSinHomoclaveValido = preg_match($regexRfcMoralSinHomoclave, $rfc) === 1;
$rfcMoralConHomoclaveValido = preg_match($regexRfcMoralConHomoclave, $rfc) === 1;

// Identificar si el RFC Corresponde a una Persona Física.
$rfcPersonaFisicaValido = $rfcFisicaSinHomoclaveValido ||
    $rfcFisicaConHomoclaveValido;

// Identificar si el RFC Corresponde a una Persona Moral.
$rfcPersonaMoralValido = $rfcMoralSinHomoclaveValido ||
    $rfcMoralConHomoclaveValido;

// Solo se Aceptan RFC de Personas Físicas.
$rfcValido = $rfcPersonaFisicaValido;

// Inicializar el Arreglo de Errores.
$errores = [];

if ($curp === '') {
    $errores['curp'] = 'La CURP es Obligatoria';
} elseif (!$curpValida) {
    $errores['curp'] = 'La CURP NO tiene un Formato Válido';
}

if ($rfc === '') {
    $errores['rfc'] = 'El RFC es Obligatorio';
} elseif ($rfcPersonaMoralValido) {
    $errores['rfc'] = 'El RFC Corresponde a una Persona Moral. Este Registro solo Admite Personas Físicas';
} elseif (!$rfcValido) {
    $errores['rfc'] = 'El RFC NO tiene un Formato Válido';
}

if (!$curpValida || !$rfcValido) {
    $_SESSION['errores']  = $errores;
    $_SESSION['curp'] = $curp;
    $_SESSION['rfc'] = $rfc;
    header('Location: formulario.php');
    exit;
}

$_SESSION['curp'] = $curp;
$_SESSION['rfc'] = $rfc;
header('Location: resultado.php');
exit;
