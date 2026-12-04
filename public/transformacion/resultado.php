<?php
session_start();

$resultado = $_SESSION['transformacion']['resultado'] ?? null;

// Sin un envío válido en esta sesión, regresar al formulario.
if (!is_array($resultado) || !isset($resultado['correo'], $resultado['clave'])) {
    header('Location: form.php');
    exit;
}

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de la transformación</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; color: #222; }
        main { max-width: 560px; margin: 0 auto; overflow-wrap: anywhere; }
    </style>
</head>
<body>
    <main>
        <h1>Resultado</h1>
        <p><strong>Correo electrónico:</strong> <?= escapar($resultado['correo']) ?></p>
        <p><strong>Clave numérica:</strong> <?= escapar($resultado['clave']) ?></p>
        <p><a href="form.php">Volver al formulario</a></p>
    </main>
</body>
</html>
