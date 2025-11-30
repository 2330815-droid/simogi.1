<?php
session_start();
include "config.php";

// Validar que venga el ID por GET
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID de tarea no válido.");
}

$id_tarea = intval($_GET['id']);

// Actualizar la tarea a completada
$sql = "UPDATE tareas SET completada = 1 WHERE id = $id_tarea";
if ($conn->query($sql)) {
    // Redirigir de nuevo al panel
    header("Location: panel_patron.php"); // <-- cambia por el archivo correcto
    exit();
} else {
    die("Error al marcar la tarea como completada: " . $conn->error);
}
?>
