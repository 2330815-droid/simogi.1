<?php
session_start();
$conn = new mysqli("localhost", "root", "", "simogi");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// verificar sesión
if (!isset($_SESSION["id_patron"])) {
    die("Acceso denegado");
}

$id_patron = $_SESSION["id_patron"];

// validar ID recibido
if (!isset($_GET["id"])) {
    die("ID no especificado");
}

$id = intval($_GET["id"]);

// borrar solo si pertenece al patrón
$sql = "DELETE FROM fertilizantes WHERE id = $id AND id_patron = $id_patron";

if ($conn->query($sql) === TRUE) {
    header("Location: panel_patron.php?msg=fertilizante_eliminado");
    exit();
} else {
    echo "Error al eliminar: " . $conn->error;
}

$conn->close();
?>
