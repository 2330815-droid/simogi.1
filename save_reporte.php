<?php
session_start();

// 1. Conexión a BD
$conn = new mysqli("localhost", "root", "", "simogi");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// 2. Validar datos recibidos
if (!isset($_POST["id_patron"]) || !isset($_POST["asunto"]) || !isset($_POST["descripcion"])) {
    die("Error: faltan datos.");
}

$id_patron   = intval($_POST["id_patron"]);
$asunto      = $conn->real_escape_string($_POST["asunto"]);
$descripcion = $conn->real_escape_string($_POST["descripcion"]);

// 3. Insertar reporte
$sql = "INSERT INTO reportes (id_patron, asunto, descripcion)
        VALUES ($id_patron, '$asunto', '$descripcion')";

if ($conn->query($sql)) {
    // 4. Redirige al panel del patrón
    header("Location: panel_patron.php?msg=reporte_guardado");
    exit();
} else {
    echo "Error al guardar: " . $conn->error;
}
?>
