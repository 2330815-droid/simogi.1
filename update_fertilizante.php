<?php
session_start();
$conn = new mysqli("localhost", "root", "", "simogi");

if ($conn->connect_error) {
    die("Error al conectar: " . $conn->connect_error);
}

if (!isset($_SESSION["id_patron"])) {
    die("Acceso denegado");
}

$id_patron = $_SESSION["id_patron"];

$id = intval($_POST["id"]);
$nombre = $conn->real_escape_string($_POST["nombre"]);
$precio = floatval($_POST["precio"]);
$tipo_medida = $conn->real_escape_string($_POST["tipo_medida"]);
$cantidad_actual = floatval($_POST["cantidad_actual"]);
$minimo = floatval($_POST["minimo"]);

$sql = "UPDATE fertilizantes SET 
        nombre='$nombre',
        precio=$precio,
        tipo_medida='$tipo_medida',
        cantidad_actual=$cantidad_actual,
        minimo=$minimo
        WHERE id=$id AND id_patron=$id_patron";

if ($conn->query($sql) === TRUE) {
    header("Location: panel_patron.php?msg=actualizado");
    exit();
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
