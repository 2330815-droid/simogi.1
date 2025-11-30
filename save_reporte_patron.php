<?php
session_start();
include "config.php";

// Verificar que el usuario esté logueado
if (!isset($_SESSION["username"]) || $_SESSION["rol"] != "ingeniero") {
    header("Location: login.php");
    exit();
}

// Validar que lleguen los datos por POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Método no permitido.");
}

$id_creador   = $_POST["id_creador"];
$id_patron    = $_POST["id_patron"];
$tipo         = $_POST["tipo"];
$asunto       = $_POST["asunto"];
$descripcion  = $_POST["descripcion"];

// Validar campos obligatorios
if (!$id_creador || !$id_patron || !$asunto || !$descripcion) {
    die("Faltan datos obligatorios.");
}

// Preparar la consulta
$stmt = $conn->prepare("
    INSERT INTO reportes_patron 
    (id_creador, id_patron, tipo, asunto, descripcion, fecha) 
    VALUES (?, ?, ?, ?, ?, NOW())
");

$stmt->bind_param("iisss", $id_creador, $id_patron, $tipo, $asunto, $descripcion);

if ($stmt->execute()) {
    // Regresar al panel del ingeniero
    header("Location: panel_ingeniero.php?success=1");
    exit();
} else {
    echo "Error al guardar el reporte: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
