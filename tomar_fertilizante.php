<?php
session_start();
if (!isset($_SESSION["username"]) || $_SESSION["rol"] != "encargado") {
    header("Location: login.php");
    exit();
}

include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = intval($_POST["id"]);
    $cantidad_tomar = floatval($_POST["cantidad"]);

    // Validación mínima
    if ($id <= 0 || $cantidad_tomar <= 0) {
        die("Error: Datos inválidos.");
    }

    // Obtener datos del fertilizante
    $q = $conn->query("SELECT * FROM fertilizantes WHERE id = $id");

    if (!$q || $q->num_rows == 0) {
        die("Error: Fertilizante no encontrado.");
    }

    $f = $q->fetch_assoc();
    $actual = floatval($f["cantidad_actual"]);
    $nombre = $f["nombre"];
    $tipo = $f["tipo_medida"]; // Si esta columna existe

    // Verificar si alcanza
    if ($cantidad_tomar > $actual) {
        echo "
        <script>
            alert('La cantidad solicitada ($cantidad_tomar $tipo) es mayor a la disponible ($actual $tipo).');
            window.location.href = 'panel_encargado.php';
        </script>";
        exit();
    }

    // Nueva cantidad
    $nueva_cantidad = $actual - $cantidad_tomar;

    // Actualizar inventario
    $update = $conn->query("
        UPDATE fertilizantes 
        SET cantidad_actual = $nueva_cantidad
        WHERE id = $id
    ");

    if (!$update) {
        die("Error al actualizar inventario: " . $conn->error);
    }

    // Guardar registro en historial_fertilizante (CORREGIDO)
    $id_enc = $_SESSION["id_usuario"];

    $conn->query("
        INSERT INTO historial_fertilizante (id_fertilizante, cantidad_tomada, encargado_id)
        VALUES ($id, $cantidad_tomar, $id_enc)
    ");

    echo "
    <script>
        alert('Has tomado $cantidad_tomar $tipo de $nombre. Inventario actualizado.');
        window.location.href = 'panel_encargado.php';
    </script>";
    exit();
}

echo 'Acceso inválido.';
?>
