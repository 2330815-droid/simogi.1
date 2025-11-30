<?php
include "config.php";

$id = $_GET["id"];

$conn->query("DELETE FROM cortes WHERE id=$id");

header("Location: panel_patron.php?msg=corte_eliminado");
exit;
?>
