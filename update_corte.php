<?php
include "config.php";

$id = intval($_POST['id']);
$id_patron = intval($_POST['id_patron']);
$lote = $_POST['lote'];
$fecha = $_POST['fecha'];
$primera = intval($_POST['primera']);
$segunda = intval($_POST['segunda']);
$tercera = intval($_POST['tercera']);
$total_cajas = intval($_POST['total_cajas']);
$peso_total = floatval($_POST['peso_total']);
$costo_total = floatval($_POST['costo_total']);

$sql = "UPDATE cortes SET 
        lote='$lote',
        fecha='$fecha',
        primera=$primera,
        segunda=$segunda,
        tercera=$tercera,
        total_cajas=$total_cajas,
        peso_total=$peso_total,
        costo_total=$costo_total
        WHERE id=$id";

if ($conn->query($sql)) {
    header("Location: panel_patron.php?msg=actualizado");
} else {
    echo "Error: " . $conn->error;
}
?>
