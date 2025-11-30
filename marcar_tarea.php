<?php
include "conexion.php";

$id = $_GET['id'];

// Marcar como completada
$conn->query("UPDATE tareas SET completada = 1 WHERE id = $id");

header("Location: panel_encargado.php");
exit;
?>
