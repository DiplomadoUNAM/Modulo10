<?php

// Arreglo de Correos Electrónicos.
$correos = [
    'juanb@noexiste.mail.com.mx',
    'ana(123)@ noexiste.mail.com.mx',
    'pedro@@mail.com.mx',
    'victoria@mail.com.mx',
    '@mail.com.mx',
    'felix_jk@mail.com.mx\n',
    'paola @ mail.com.mx',
    'arturo@prueba.com.mx,',
];

// Inicializar el Arreglo de Correos Procesados:
$procesados = [];

// Recorrer el Arreglo de Correos:
foreach ($correos as $correo) {
    // Crear el Registro Individual:
    $revisado = [
        'original' => $correo,
        'limpio' => null,
        'valido' => null,
        'estatus' => null
    ];

    // Limpiar el Correo Electrónico:
    $limpio = filter_var($correo, FILTER_SANITIZE_EMAIL);

    // Almacenar el Correo Limpio:
    $revisado['limpio'] = $limpio;

    // Validar el Correo Electrónico:
    $validado = filter_var($correo, FILTER_VALIDATE_EMAIL);

    if ($validado !== false) {
        // El Correo Original es Válido:
        $revisado['valido'] = $validado;
        $revisado['estatus'] = 'OK';
    } else {
        // Validar el Correo Limpio:
        $validado = filter_var($limpio, FILTER_VALIDATE_EMAIL);
        
        if ($validado !== false) {
            // El Correo Limpio es Válido.
            $revisado['valido'] = $validado;
            $revisado['estatus'] = 'REVISAR';
        } else {
            // El Correo Sigue Siendo Inválido.
            $revisado['valido'] = false;
            $revisado['estatus'] = 'INVÁLIDO';
        }
    }
    // Almacenar el Registro Procesado:
    $procesados[] = $revisado;
}
