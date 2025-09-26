<?php
require_once __DIR__ . "/../config/database.php";

function guardarMensaje($nombre, $correo, $mensaje) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO mensajes (nombre, correo, mensaje) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $correo, $mensaje);
    $stmt->execute();
    $stmt->close();
}

function processContactForm() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        guardarMensaje($_POST['nombre'], $_POST['correo'], $_POST['mensaje']);
        return true;
    }
    return false;
}

function getMessages() {
    return obtenerMensajes();
}


function obtenerMensajes() {
    global $conn;
    $result = $conn->query("SELECT * FROM mensajes ORDER BY fecha DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}