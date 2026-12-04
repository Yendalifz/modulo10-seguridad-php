<?php
session_start();

// Solo se procesa el envío del formulario mediante POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

// Leer los valores originales para poder devolverlos si hay errores.
$correoIngresado = filter_input(INPUT_POST, 'correo', FILTER_UNSAFE_RAW);
$claveIngresada = filter_input(INPUT_POST, 'clave', FILTER_UNSAFE_RAW);

// Validación del correo con filter_input()
$correoValido = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
$errores = [];

// Se evita mostrar un resultado anterior después de un envío inválido.
unset($_SESSION['transformacion']['resultado']);

if ($correoIngresado === null || (is_string($correoIngresado) && trim($correoIngresado) === '')) {
    $errores['correo'] = 'El correo electrónico es obligatorio.';
} elseif (!is_string($correoIngresado) || $correoValido === false) {
    $errores['correo'] = 'Ingresa un correo electrónico con formato válido.';
}

if ($claveIngresada === null || (is_string($claveIngresada) && trim($claveIngresada) === '')) {
    $errores['clave'] = 'La clave numérica es obligatoria.';
} elseif (!is_string($claveIngresada)) {
    $errores['clave'] = 'La clave debe ser un entero positivo, mayor que cero.';
} else {
    $claveIngresada = trim($claveIngresada);

    if (preg_match('/\A[0-9]+\z/', $claveIngresada) !== 1 || ltrim($claveIngresada, '0') === '') {
        $errores['clave'] = 'La clave debe ser un entero positivo, mayor que cero.';
    }
}

if ($errores !== []) {
    $_SESSION['transformacion']['errores'] = $errores;
    $_SESSION['transformacion']['previos'] = [
        'correo' => is_string($correoIngresado) ? $correoIngresado : '',
        'clave' => is_string($claveIngresada) ? $claveIngresada : '',
    ];

    // PRG también en los errores: POST -> redirección -> GET del formulario.
    header('Location: form.php', true, 303);
    exit;
}

// Transformar solo después de pasar todas las validaciones.
$correoTransformado = mb_strtolower($correoValido, 'UTF-8');
$claveSinCeros = ltrim($claveIngresada, '0');
$claveTransformada = str_pad($claveSinCeros, 6, '0', STR_PAD_LEFT);

// str_pad() no recorta las claves que ya tienen seis cifras o más.
$_SESSION['transformacion']['resultado'] = [
    'correo' => $correoTransformado,
    'clave' => $claveTransformada,
];
unset($_SESSION['transformacion']['errores'], $_SESSION['transformacion']['previos']);

header('Location: resultado.php', true, 303);
exit;
