<?php
$mensajes = obtenerMensajes();

if (!empty($mensajes)) {
    echo "<ul>";
    foreach ($mensajes as $m) {
        echo "<li><strong>" . htmlspecialchars($m['nombre']) . "</strong> (" . htmlspecialchars($m['correo']) . "): " .
             htmlspecialchars($m['mensaje']) . " <em>[" . $m['fecha'] . "]</em></li>";
    }
    echo "</ul>";
} else {
    echo "<p>No hay mensajes todavía.</p>";
}
?>