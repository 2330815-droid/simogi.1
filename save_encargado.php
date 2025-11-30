<?php
session_start();
include "config.php";

// Validar que el patrón está logueado
if (!isset($_SESSION["username"]) || $_SESSION["rol"] != "patron") {
    die("Acceso denegado.");
}

// Validar que vienen los datos
if (
    !isset($_POST['id_patron']) ||
    !isset($_POST['nombre']) ||
    !isset($_POST['telefono']) ||
    !isset($_POST['password'])
) {
    die("Faltan datos del formulario.");
}

$id_patron  = intval($_POST['id_patron']);
$nombre     = $conn->real_escape_string($_POST['nombre']);
$telefono   = $conn->real_escape_string($_POST['telefono']);
$password   = $conn->real_escape_string($_POST['password']); 

// INSERTAR EN TABLA CORRECTA: encargados
$sql = "
    INSERT INTO encargados (id_patron, nombre, telefono, password)
    VALUES ($id_patron, '$nombre', '$telefono', '$password')
";

if ($conn->query($sql)) {
    header("Location: panel_patron.php?encargado=ok");
    exit();
} else {
    echo "Error al registrar encargado: " . $conn->error;
}
?>
