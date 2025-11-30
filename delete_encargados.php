<?php
session_start();
require "config.php";

// Verificar sesión del patrón
if (!isset($_SESSION["username"]) || $_SESSION["rol"] != "patron") {
    header("Location: login.php");
    exit;
}

// ID del patrón (desde sesión)
$id_patron = $_SESSION["id_usuario"];

// Ejecutar eliminación
$sql = "DELETE FROM encargados WHERE id_patron = $id_patron";

if ($conn->query($sql)) {
    echo "
    <script>
        alert('Todos los encargados han sido eliminados correctamente.');
        window.location.href = 'panel_patron.php';
    </script>
    ";
} else {
    echo "
    <script>
        alert('Error al eliminar encargados: " . $conn->error . "');
        window.location.href = 'panel_patron.php';
    </script>
    ";
}

$conn->close();
?>
