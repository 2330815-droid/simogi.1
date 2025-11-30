<?php
include "config.php";

$id_patron = intval($_POST['id_patron']);
$nombre = $_POST['nombre'];
$cantidad = intval($_POST['cantidad']); // cantidad comprada
$precio = floatval($_POST['precio']);

// Guardar insumo y asignar cantidad_actual = cantidad_total
$sql = "INSERT INTO insumos (id_patron, nombre, cantidad_total, cantidad_actual, precio)
        VALUES ($id_patron, '$nombre', $cantidad, $cantidad, $precio)";
$conn->query($sql);

header("Location: panel_patron.php#insumos");
exit();
?>
