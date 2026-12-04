<?php
session_start();

$errores = $_SESSION['transformacion']['errores'] ?? [];
$previos = $_SESSION['transformacion']['previos'] ?? ['correo' => '', 'clave' => ''];
unset($_SESSION['transformacion']['errores'], $_SESSION['transformacion']['previos']);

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
    <title>Transformar datos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; color: #222; }
        main { max-width: 560px; margin: 0 auto; }
        label { display: block; margin-bottom: 6px; }
        input { box-sizing: border-box; width: 100%; padding: 10px; font-size: 1rem; }
        .campo { margin-bottom: 20px; }
        .error { color: #b22222; font-weight: bold; }
        button { padding: 8px 18px; font-size: 1rem; cursor: pointer; }
    </style>
</head>
<body>
    <main>
        <h1>Transformar datos</h1>
        <p>Ingresa un correo y una clave numérica para transformarlos.</p>

        <form action="procesar.php" method="post">
            <div class="campo">
                <label for="correo">Correo electrónico:</label>
                <input type="email" id="correo" name="correo" required
                    value="<?= escapar($previos['correo']) ?>"
                    <?php if (isset($errores['correo'])): ?>
                        aria-invalid="true" aria-describedby="error-correo"
                    <?php endif; ?>>

                <?php if (isset($errores['correo'])): ?>
                    <p class="error" id="error-correo" role="alert"><?= escapar($errores['correo']) ?></p>
                <?php endif; ?>
            </div>

            <div class="campo">
                <label for="clave">Clave numérica:</label>
                <input type="text" id="clave" name="clave" inputmode="numeric"
                    pattern="[0-9]+" required value="<?= escapar($previos['clave']) ?>"
                    aria-describedby="ayuda-clave<?= isset($errores['clave']) ? ' error-clave' : '' ?>"
                    <?= isset($errores['clave']) ? 'aria-invalid="true"' : '' ?>>
                <p id="ayuda-clave">Usa un entero mayor que cero. Si tiene menos de seis cifras, agregaremos ceros a la izquierda.</p>

                <?php if (isset($errores['clave'])): ?>
                    <p class="error" id="error-clave" role="alert"><?= escapar($errores['clave']) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit">Enviar</button>
        </form>
    </main>
</body>
</html>
