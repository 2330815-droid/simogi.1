<?php
session_start();
include "config.php";

if (!isset($_SESSION["username"]) || $_SESSION["rol"] != "patron") {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_patron = intval($_SESSION["id_usuario"]);
    $lugar = $conn->real_escape_string($_POST['lugar']);
    $largo = floatval($_POST['largo']);
    $ancho = floatval($_POST['ancho']);
    $distancia = floatval($_POST['distancia']);
    $bordos = intval($_POST['metros']); // cantidad de bordos
    $fecha = date("Y-m-d");

    if ($largo <= 0 || $ancho <= 0 || $distancia <= 0 || $bordos <= 0) {
        die("Valores inválidos");
    }

    // Calcular plantas aproximadas
    $plantas_por_bordo = ($largo * $ancho) / ($distancia * $distancia) * 2;
    $plantas_totales = intval(round($plantas_por_bordo * $bordos));

    // Guardar área en la base de datos
    $sql = "INSERT INTO areas (id_patron, lugar, metros, largo, ancho, fecha, distancia)
            VALUES ($id_patron, '$lugar', $bordos, $largo, $ancho, '$fecha', $distancia)";

    if ($conn->query($sql)) {
        header("Location: panel_patron.php?plantas=$plantas_totales");
        exit();
    } else {
        die("Error al guardar: " . $conn->error);
    }
}
?>
