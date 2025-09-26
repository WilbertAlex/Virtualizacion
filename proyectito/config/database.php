<?php
/**
 * Configuración de la base de datos y archivos
 */

// 🔹 Configuración de conexión a MySQL
$host = "localhost";
$user = "root";
$pass = ""; // En Laragon la contraseña de root está vacía por defecto
$db   = "proyectito"; // Nombre de tu base de datos

// Crear conexión
$conn = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}

// 🔹 Configuración general del sitio
define('SITE_NAME', 'Formulario de Contacto');
define('SITE_DESCRIPTION', 'Envíanos tu mensaje y aparecerá en la lista de abajo');
?>
