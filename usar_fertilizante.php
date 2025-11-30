<?php
session_start();
include "config.php";

// Validar encargado
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "encargado") {
    die("Acceso denegado");
}

$id_fert = intval($_POST["id_fertilizante"]);
$cantidad_usada = floatval($_POST["cantidad_usada"]);
$medida = $_POST["medida"];

// Obtener fertilizante
$sql = "SELECT * FROM fertilizantes WHERE id = $id_fert";
$res = $conn->query($sql);

if ($res->num_rows == 0) {
    die("Fertilizante no encontrado");
}

$fert = $res->fetch_assoc();

// Verificar que la medida coincida
if ($fert["tipo_medida"] != $medida) {
    die("Error: El fertilizante usa medida '{$fert['tipo_medida']}', no '$medida'");
}

// Verificar que exista suficiente cantidad
if ($fert["cantidad_actual"] < $cantidad_usada) {
    die("No hay suficiente cantidad para usar.");
}

$nueva_cantidad = $fert["cantidad_actual"] - $cantidad_usada;

// Actualizar cantidad
$u = "UPDATE fertilizantes SET cantidad_actual = $nueva_cantidad WHERE id = $id_fert";
$conn->query($u);

// Regresar al panel
header("Location: panel_encargado.php?msg=descontado");
exit();
?>
