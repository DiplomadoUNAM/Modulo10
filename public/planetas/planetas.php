<?php

// Solo se Acepta GET; Cualquier Otro Acceso Regresa al Formulario
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Location: planetas.php');
    exit;
}

// Arreglo Asociativo con los 8 Planetas.
$planetas = [
        [
        'nombre' => "Mercurio",
        'descripcion' => 'Es el Planeta más Cercano al Sol y el más Pequeño del Sistema Solar. Es un Mundo Rocoso de Tipo Terrestre, con una Superficie muy Craterizada similar a la de la Luna, debido a la Ausencia de una Atmósfera Densa que pueda Erosionar o Suavizar los Impactos',
    ],
    [
        'nombre' => "Venus",
        'descripcion' => 'Es el Segundo Planeta del Sistema Solar en Orden de Proximidad al Sol y el Tercero Más Pequeño después de Mercurio y Marte. Al igual que Mercurio, carece de Satélites Naturales',
    ],
    [
        'nombre' => "Tierra",
        'descripcion' => 'Es el Planeta del Sistema Solar donde Habita la Humanidad y que Orbita alrededor de su Estrella, el Sol, en la Tercera Órbita más Interna. Es el Más Denso y el Quinto Mayor de los Ocho Planetas del Sistema Solar',
    ],
    [
        'nombre' => "Marte",
        'descripcion' => 'Es el Cuarto Planeta en Orden de Distancia al Sol y el Segundo Más Pequeño del Sistema Solar, después de Mercurio',
    ],
    [
        'nombre' => "Júpiter",
        'descripcion' => 'Es el Planeta Más Grande del Sistema Solar y el Quinto en Orden de Lejanía al Sol. Es un Gigante Gaseoso que forma parte de los Denominados Planetas Exteriores',
    ],
    [
        'nombre' => "Saturno",
        'descripcion' => 'Es el Sexto Planeta del Sistema Solar contando desde el Sol, el Segundo en Tamaño y Masa después de Júpiter y uno de los pocos con un Sistema de Anillos pero el Único Visible desde la Tierra',
    ],
    [
        'nombre' => "Urano",
        'descripcion' => 'Es el Séptimo Planeta del Sistema Solar, el Tercero de Mayor Tamaño, y el Cuarto Más Masivo',
    ],
    [
        'nombre' => "Neptuno",
        'descripcion' => 'Es el Octavo Planeta en Distancia respecto al Sol y el Más Lejano del Sistema Solar. Forma parte de los Denominados Planetas Exteriores, y dentro de estos, es uno de los Gigantes Helados y es el Primero que fue Descubierto gracias a Predicciones Matemáticas',
    ],
];

// Recibir y Validar el Índice Mediante GET.
$indice = filter_input(INPUT_GET, 'planeta', FILTER_VALIDATE_INT, [
    'options' => [
        'min_range' => 0,
        'max_range' => count($planetas)-1
        ],
    ]);

// Obtener la Información del Planeta.
$planeta = is_int($indice) ? $planetas[$indice] : null;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Planetas</title>
</head>
<body>
    <h1>Planetas</h1>
    <?php if ($planeta !== null): ?>
        <h3><?php echo htmlspecialchars($planeta['nombre'], ENT_QUOTES, 'UTF-8'); ?></h3>
        <p><?php echo htmlspecialchars($planeta['descripcion'], ENT_QUOTES, 'UTF-8'); ?></p>
    <?php else: ?>
        <p>Indique un Número Válido de Planeta (0 al 7) para Conocer su Descripción</p>
    <?php endif; ?>
</body>
</html>
