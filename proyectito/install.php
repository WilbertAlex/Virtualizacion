<?php
/**
 * Script de instalación y verificación del sistema
 */

echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Instalación - Formulario de Contacto</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .success { color: #28a745; background: #d4edda; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .error { color: #dc3545; background: #f8d7da; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .info { color: #0c5460; background: #d1ecf1; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .btn { background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px 0; }
    </style>
</head>
<body>";

echo "<h1>🚀 Instalación del Formulario de Contacto</h1>";

// Verificar versión de PHP
echo "<h2>Verificación del Sistema</h2>";

if (version_compare(PHP_VERSION, '7.4.0') >= 0) {
    echo "<div class='success'>✅ PHP " . PHP_VERSION . " (Compatible)</div>";
} else {
    echo "<div class='error'>❌ PHP " . PHP_VERSION . " (Se requiere PHP 7.4 o superior)</div>";
}

// Verificar directorio data
echo "<h2>Verificación de Directorios</h2>";

$dataDir = __DIR__ . '/data/';
if (!is_dir($dataDir)) {
    if (mkdir($dataDir, 0755, true)) {
        echo "<div class='success'>✅ Directorio 'data/' creado correctamente</div>";
    } else {
        echo "<div class='error'>❌ No se pudo crear el directorio 'data/'</div>";
    }
} else {
    echo "<div class='success'>✅ Directorio 'data/' existe</div>";
}

// Verificar permisos de escritura
if (is_writable($dataDir)) {
    echo "<div class='success'>✅ Permisos de escritura en 'data/' correctos</div>";
} else {
    echo "<div class='error'>❌ Sin permisos de escritura en 'data/'. Ejecutar: chmod 755 data/</div>";
}

// Verificar archivos principales
echo "<h2>Verificación de Archivos</h2>";

$archivos = [
    'index.php' => 'Archivo principal',
    'config/database.php' => 'Configuración',
    'includes/functions.php' => 'Funciones PHP',
    'includes/header.php' => 'Header HTML',
    'includes/footer.php' => 'Footer HTML',
    'views/contact-form.php' => 'Vista del formulario',
    'views/messages-list.php' => 'Vista de mensajes',
    'assets/css/styles.css' => 'Estilos CSS'
];

$todosExisten = true;
foreach ($archivos as $archivo => $descripcion) {
    if (file_exists($archivo)) {
        echo "<div class='success'>✅ $descripcion ($archivo)</div>";
    } else {
        echo "<div class='error'>❌ Falta: $descripcion ($archivo)</div>";
        $todosExisten = false;
    }
}

// Crear archivo de prueba
echo "<h2>Prueba de Escritura</h2>";
$testFile = $dataDir . 'test.txt';
if (file_put_contents($testFile, 'Prueba de escritura: ' . date('Y-m-d H:i:s'))) {
    echo "<div class='success'>✅ Prueba de escritura exitosa</div>";
    unlink($testFile); // Eliminar archivo de prueba
} else {
    echo "<div class='error'>❌ Error en prueba de escritura</div>";
}

// Resumen final
echo "<h2>Resumen de Instalación</h2>";

if ($todosExisten && is_writable($dataDir) && version_compare(PHP_VERSION, '7.4.0') >= 0) {
    echo "<div class='success'>
        <h3>🎉 ¡Instalación Completada!</h3>
        <p>El sistema está listo para usar.</p>
        <a href='index.php' class='btn'>Ir al Formulario de Contacto</a>
    </div>";
} else {
    echo "<div class='error'>
        <h3>⚠️ Instalación Incompleta</h3>
        <p>Por favor, corrige los errores mostrados arriba antes de continuar.</p>
    </div>";
}

echo "<div class='info'>
    <h3>📋 Instrucciones de Uso</h3>
    <ol>
        <li>Accede a <strong>index.php</strong> para usar el formulario</li>
        <li>Los mensajes se guardan en <strong>data/messages.txt</strong></li>
        <li>Personaliza estilos en <strong>assets/css/styles.css</strong></li>
        <li>Modifica configuración en <strong>config/database.php</strong></li>
    </ol>
</div>";

echo "</body></html>";
?>
