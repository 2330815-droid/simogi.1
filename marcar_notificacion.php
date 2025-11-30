<?php
require "config.php";

$id = $_GET['id'];

$conn->query("UPDATE notificaciones SET leido = 1 WHERE id = $id");

header("Location: panel_ingeniero.php");
exit;
?>
