<?php
session_start();
$conn = new mysqli("localhost", "root", "", "simogi");

if ($conn->connect_error) {
    die("Error: " . $conn->connect_error);
}

// Verificar sesión de patrón
if (!isset($_SESSION["id_patron"])) {
    die("Acceso denegado");
}

$id_patron = $_SESSION["id_patron"];

// Recibir datos del formulario
$encargado_id = $_POST["encargado_id"];
$titulo       = $_POST["titulo"];
$descripcion  = $_POST["descripcion"];

// Insertar tarea
$sql = "INSERT INTO tareas (encargado_id, titulo, descripcion, id_patron, fecha)
        VALUES ('$encargado_id', '$titulo', '$descripcion', '$id_patron', NOW())";

if ($conn->query($sql) === TRUE) {
    header("Location: panel_patron.php?msg=tarea_guardada");
    exit();
} else {
    echo "Error al guardar tarea: " . $conn->error;
}

$conn->close();
?>
