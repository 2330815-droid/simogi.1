<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_patron   = $_POST["id_patron"];
    $lote        = $_POST["lote"];
    $fecha       = $_POST["fecha"];
    $primera     = $_POST["primera"];
    $segunda     = $_POST["segunda"];
    $tercera     = $_POST["tercera"];
    $total_cajas = $_POST["total_cajas"];
    $peso_total  = $_POST["peso_total"];
    $costo_total = $_POST["costo_total"];

    // Validación básica (opcional)
    if ($primera < 0 || $segunda < 0 || $tercera < 0 || $total_cajas < 0 || $peso_total < 0 || $costo_total < 0) {
        echo "Valores inválidos.";
        exit;
    }

    $sql = "INSERT INTO cortes 
            (id_patron, lote, fecha, primera, segunda, tercera, total_cajas, peso_total, costo_total)
            VALUES 
            ('$id_patron', '$lote', '$fecha', '$primera', '$segunda', '$tercera', '$total_cajas', '$peso_total', '$costo_total')";

    if ($conn->query($sql) === TRUE) {
        header("Location: panel_patron.php?msg=corte_registrado");
        exit;
    } else {
        echo "Error al guardar: " . $conn->error;
    }

    $conn->close();
}
?>
