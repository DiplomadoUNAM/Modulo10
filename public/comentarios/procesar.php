<?php

session_start();

// Solo se Acepta POST; Cualquier Otro Acceso Regresa al Formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulario.php');
    exit;
}

// Obtener el Comentario Enviado:
$comentario = $_POST['comentario'] ?? '';

// Validar que el Comentario NO esté Vacío:
if (trim($comentario) === '') {
    $error = 'El Comentario es Obligatorio';
    $_SESSION['error'] = $error;
    header('Location: formulario.php');
    exit;
}

// Arreglo de Etiquetas HTML Permitidas:
$etiquetasPermitidas = [
    'b',
    'i',
    'p',
    'br',
    'ul',
    'ol',
    'li'
];

// Crear Expresión Regular con Etiquetas Permitidas:
$patron = '~</?(?:' . implode('|', $etiquetasPermitidas) . ')>~i';

// Eliminar Temporalmente las Etiquetas Permitidas:
$comentarioRevisado = preg_replace($patron, '', $comentario);

// Buscar Etiquetas HTML No Permitidas o con Atributos.
if (preg_match('/<[^>]*>/', $comentarioRevisado)) {
    $error = 'Solo se Permiten las Etiquetas Enlistadas';
    $_SESSION['error']  = $error;
    $_SESSION['comentario'] = $comentario;
    header('Location: formulario.php');
    exit;
}

// Si las Validaciones son Correctas, Mostrar el Resultado:
$_SESSION['comentario'] = $comentario;
header('Location: resultado.php');
exit;
