<?php
session_start();
require_once __DIR__ . '/funciones.php';

// El procesamiento solo admite envíos POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

// No se confía en el navegador: alguien podría enviar comentario[]=valor.
$entrada = $_POST['comentario'] ?? '';
unset($_SESSION['comentarios']['resultado']);

if (!is_string($entrada)) {
    $revision = ['html' => '', 'error' => 'El comentario debe ser un texto.'];
    $entrada = '';
} else {
    $revision = revisarComentario($entrada);
}

if ($revision['error'] !== '') {
    $_SESSION['comentarios']['error'] = $revision['error'];
    $_SESSION['comentarios']['previo'] = $entrada;

    // POST, redirección 303 -> GET del formulario con el error.
    header('Location: form.php', true, 303);
    exit;
}

unset($_SESSION['comentarios']['error'], $_SESSION['comentarios']['previo']);
$_SESSION['comentarios']['resultado'] = $revision['html'];

// POST, redirección 303 -> GET del resultado.
header('Location: resultado.php', true, 303);
exit;
