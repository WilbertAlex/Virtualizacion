<?php
/**
 * Archivo principal del formulario de contacto
 * Estructura organizada por carpetas
 */

// Cargar configuración
require_once 'config/database.php';

// Cargar funciones
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    guardarMensaje($_POST['nombre'], $_POST['correo'], $_POST['mensaje']);
}

$mensajes = obtenerMensajes();

// Cargar header
include 'includes/header.php';

// Cargar formulario
include 'views/contact-form.php';

// Cargar lista de mensajes
include 'views/messages-list.php';

// Cargar footer
include 'includes/footer.php';
?>
