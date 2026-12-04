<?php

const ETIQUETAS_PERMITIDAS = '<b><i><p><br><ul><ol><li>';

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Devuelve el HTML seguro o un mensaje de error, sin modificar la sesión.
function revisarComentario(string $entrada): array
{
    $comentario = trim($entrada);

    if ($comentario === '') {
        return ['html' => '', 'error' => 'El comentario es obligatorio.'];
    }

    // Si quitar las etiquetas prohibidas cambia la entrada, se rechaza.
    // se muestra un error
    if (strip_tags($comentario, ETIQUETAS_PERMITIDAS) !== $comentario) {
        return ['html' => '', 'error' => 'Solo se permiten las etiquetas enlistadas.'];
    }

    // Separar texto y etiquetas para construir una salida con formato limitado.
    $partes = preg_split('/(<[^>]*>)/s', $comentario, -1, PREG_SPLIT_DELIM_CAPTURE);
    $html = '';

    foreach ($partes as $indice => $parte) {
        if ($indice % 2 === 0) {
            // El texto se escapa; las entidades existentes siguen siendo texto.
            $html .= htmlspecialchars($parte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false);
            continue;
        }

        // Solo se aceptan estos nombres, sin atributos de ningún tipo.
        $esEtiqueta = preg_match(
            '~\A<(/?)(b|i|p|br|ul|ol|li)\s*(/?)>\z~i',
            $parte,
            $coincidencias
        ) === 1;

        if (!$esEtiqueta) {
            return ['html' => '', 'error' => 'Las etiquetas permitidas deben escribirse sin atributos.'];
        }

        $cierre = $coincidencias[1];
        $nombre = strtolower($coincidencias[2]);
        $autocierre = $coincidencias[3];

        if (($nombre === 'br' && $cierre !== '') || ($nombre !== 'br' && $autocierre !== '')) {
            return ['html' => '', 'error' => 'Usa <br> para los saltos y etiquetas de apertura y cierre para el resto.'];
        }

        $html .= '<' . $cierre . $nombre . '>';
    }

    // Un comentario de solo etiquetas, espacios o &nbsp; también está vacío.
    $textoVisible = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    if (preg_match('/[^\s\p{Z}\x{200B}\x{FEFF}]/u', $textoVisible) !== 1) {
        return ['html' => '', 'error' => 'Escribe contenido en el comentario; las etiquetas solas no son suficientes.'];
    }

    return ['html' => $html, 'error' => ''];
}
