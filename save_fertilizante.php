<?php
session_start();
include "config.php";

if (!isset($_SESSION["username"]) || $_SESSION["rol"] != "patron") {
    header("Location: login.php");
    exit();
}

$id_patron = intval($_SESSION["id_usuario"]);
$nombre = $conn->real_escape_string($_POST['nombre']);
$precio = floatval($_POST['precio']);
$tipo_medida = $conn->real_escape_string($_POST['tipo_medida']);
$cantidad = floatval($_POST['cantidad']);
$minimo = floatval($_POST['minimo']);

// Guardar fertilizante
$sql = "INSERT INTO fertilizantes 
        (id_patron, nombre, precio, tipo_medida, cantidad_actual, cantidad_total, minimo)
        VALUES ($id_patron, '$nombre', $precio, '$tipo_medida', $cantidad, $cantidad, $minimo)";

if ($conn->query($sql)) {
    header("Location: panel_patron.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>
