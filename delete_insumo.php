<?php
// delete_insumo.php
include "config.php"; // tu conexión a la DB

if (!isset($_GET['id'])) {
    die("ID no proporcionado");
}

$id = intval($_GET['id']);

// Eliminar el insumo
if ($conn->query("DELETE FROM insumos WHERE id=$id")) {
    // Redirigir al mismo panel después de eliminar
    header("Location: panel_patron.php#insumos");
    exit();
} else {
    echo "Error al eliminar el insumo: " . $conn->error;
}
?>
