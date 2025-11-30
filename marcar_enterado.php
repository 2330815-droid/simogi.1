<?php
include "config.php";

$id = $_GET['id'];
$id_ing = $_GET['id_ing']; // id del ingeniero creador

// 1. Marcar como enterado
$conn->query("UPDATE reportes_patron SET enterado = 1 WHERE id = $id");

// 2. Crear notificación para el ingeniero
$mensaje = "Tu reporte #$id fue marcado como ENTERADO por el patrón.";

$conn->query("
    INSERT INTO notificaciones (id_usuario, mensaje)
    VALUES ($id_ing, '$mensaje')
");

header("Location: panel_patron.php?msg=enterado");
exit;
?>
