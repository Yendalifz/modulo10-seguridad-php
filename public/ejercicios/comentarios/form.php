<?php
session_start();
require_once __DIR__ . '/funciones.php';

$error = $_SESSION['comentarios']['error'] ?? '';
$previo = $_SESSION['comentarios']['previo'] ?? '';

unset($_SESSION['comentarios']['error'], $_SESSION['comentarios']['previo']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comentarios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main>
        <h1>Comentarios</h1>

        <form action="procesar.php" method="post">
            <label for="comentario">Ingresa un comentario:</label>
            <textarea id="comentario" name="comentario" rows="7" required
                aria-describedby="ayuda<?= $error !== '' ? ' error' : '' ?>"
                <?= $error !== '' ? 'aria-invalid="true"' : '' ?>><?= escapar($previo) ?></textarea>

            <?php if ($error !== ''): ?>
                <p id="error" class="error" role="alert"><?= escapar($error) ?></p>
            <?php endif; ?>

            <p id="ayuda">
                Se permiten las siguientes etiquetas:
                <code><?= escapar(ETIQUETAS_PERMITIDAS) ?></code>.<br>
                Escríbelas sin atributos.
            </p>

            <button type="submit">Enviar</button>
        </form>
    </main>
</body>
</html>
