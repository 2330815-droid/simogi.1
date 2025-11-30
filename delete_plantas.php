<?php
session_start();
include "config.php";

// Validar sesión del patrón
if (!isset($_SESSION["username"]) || $_SESSION["rol"] != "patron") {
    header("Location: login.php");
    exit();
}

$id_patron = intval($_SESSION["id_usuario"]);

// Borrar todas las áreas del patrón
$sql = "DELETE FROM areas WHERE id_patron = $id_patron";

if ($conn->query($sql)) {
    // Redirige al panel con mensaje de éxito
    header("Location: panel_patron.php?mensaje=plantas_borradas");
    exit();
} else {
    echo "Error al borrar las plantas: " . $conn->error;
}
?>
