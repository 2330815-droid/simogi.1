<?php
session_start();
include "config.php";

if (!isset($_SESSION["username"]) || $_SESSION["rol"] != "ingeniero") {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION["id_usuario"];
$id_reporte = intval($_GET['id']);

$q = $conn->query("SELECT * FROM reportes_patron WHERE id = $id_reporte AND id_creador = $id_usuario");

if ($q->num_rows == 0) {
    die("No tienes permiso para eliminar este reporte.");
}

$conn->query("DELETE FROM reportes_patron WHERE id = $id_reporte");

header("Location: panel_ingeniero.php");
exit();
?>
