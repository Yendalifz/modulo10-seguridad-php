<?php
session_start();

$comentario = $_SESSION['comentarios']['resultado'] ?? '';
if (!is_string($comentario) || $comentario === '') {
    header('Location: form.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado del comentario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main>
        <h1>Gracias por tu comentario</h1>
        <p>Este es tu comentario:</p>

        <div class="comentario">
            <?php // Solo se renderiza el HTML reconstruido por revisarComentario(). ?>
            <?= $comentario ?>
        </div>

        <p><a href="form.php">Regresar al formulario</a></p>
    </main>
</body>
</html>
