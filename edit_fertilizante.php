<?php
session_start();
$conn = new mysqli("localhost", "root", "", "simogi");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// verificar sesión
if (!isset($_SESSION["id_patron"])) {
    die("Acceso denegado");
}

$id_patron = $_SESSION["id_patron"];

// validar ID
if (!isset($_GET["id"])) {
    die("ID no especificado");
}

$id = intval($_GET["id"]);

// obtener datos del fertilizante
$sql = "SELECT * FROM fertilizantes WHERE id = $id AND id_patron = $id_patron";
$res = $conn->query($sql);

if ($res->num_rows == 0) {
    die("Fertilizante no encontrado o no pertenece al patrón");
}

$fert = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Fertilizante</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="p-4">

<div class="container">
    <h2><i class="bi bi-pencil-square"></i> Editar Fertilizante</h2>
    <hr>

    <form action="update_fertilizante.php" method="POST" class="row g-3">

        <input type="hidden" name="id" value="<?php echo $fert['id']; ?>">

        <div class="col-md-4">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?php echo $fert['nombre']; ?>" required>
        </div>

        <div class="col-md-2">
            <label>Precio</label>
            <input type="number" step="0.01" name="precio" class="form-control" value="<?php echo $fert['precio']; ?>" required>
        </div>

        <div class="col-md-2">
            <label>Tipo medida</label>
            <select name="tipo_medida" class="form-control" required>
                <option value="ml" <?php if ($fert["tipo_medida"]=="ml") echo "selected"; ?>>ml</option>
                <option value="kg" <?php if ($fert["tipo_medida"]=="kg") echo "selected"; ?>>kg</option>
            </select>
        </div>

        <div class="col-md-2">
            <label>Cantidad actual</label>
            <input type="number" step="0.01" name="cantidad_actual" class="form-control" value="<?php echo $fert['cantidad_actual']; ?>" required>
        </div>

        <div class="col-md-2">
            <label>Mínimo</label>
            <input type="number" step="0.01" name="minimo" class="form-control" value="<?php echo $fert['minimo']; ?>" required>
        </div>

        <div class="col-md-12">
            <button class="btn btn-success">Actualizar</button>
            <a href="panel_patron.php" class="btn btn-secondary">Volver</a>
        </div>

    </form>
</div>

</body>
</html>
