<?php

$correos = [
    'juanb@noexiste.mail.com.mx',
    'ana(123)@ noexiste.mail.com.mx',
    'pedro@@mail.com.mx',
    'victoria@mail.com.mx',
    '@mail.com.mx',
    'felix_jk@mail.com.mx\n',
    'paola @ mail.com.mx',
    'arturo@prueba.com.mx',
];

$procesados = [];

foreach ($correos as $correo) {
    // Limpiar el correo.
    $limpio = filter_var($correo, FILTER_SANITIZE_EMAIL);

    // Validar el resultado de la limpieza.
    $validado = filter_var($limpio, FILTER_VALIDATE_EMAIL);

    // Determinar el estatus.
    if ($validado === false) {
        $estatus = 'INVÁLIDO';
    } elseif ($correo === $limpio) {
        $estatus = 'OK';
    } else {
        $estatus = 'REVISAR';
    }

    // Guardar los resultados de este correo.
    $procesados[] = [
        'original' => $correo,
        'limpio' => $limpio,
        'valido' => $validado === false ? '' : $validado,
        'estatus' => $estatus,
    ];
}