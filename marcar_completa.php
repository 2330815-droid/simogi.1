<?php
session_start();
include "config.php";

// Verifica que el encargado haya iniciado sesión
if (!isset($_SESSION["id_encargado"])) {
    header("Location: login_encargado.php");
    exit;
}

// Verifica que se envió el ID de la tarea
if (!isset($_GET['id'])) {
    die("ID de tarea no recibido");
}

$tarea_id = intval($_GET['id']);
$encargado_id = intval($_SESSION["id_encargado"]);

// Verifica que la tarea pertenece al encargado
$verificar = $conn->query("
    SELECT id 
    FROM tareas 
    WHERE id = $tarea_id 
      AND encargado_id = $encargado_id
");

if ($verificar->num_rows === 0) {
    die("No tienes permiso para modificar esta tarea.");
}

// Marcar como completada
$conn->query("
    UPDATE tareas 
    SET completada = 1 
    WHERE id = $tarea_id
");

header("Location: panel_encargado.php");
exit;
?>
