<?php
include "config.php";

if (!isset($_GET['id'])) {
    die("ID no proporcionado");
}

$id = intval($_GET['id']);
$q = $conn->query("SELECT * FROM cortes WHERE id=$id");

if ($q->num_rows == 0) {
    die("Registro no encontrado");
}

$r = $q->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Corte</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">
    <h2 class="mb-4">Editar Corte</h2>

    <form action="update_corte.php" method="POST" class="row g-3">
        <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
        <input type="hidden" name="id_patron" value="<?php echo $r['id_patron']; ?>">

        <div class="col-md-4">
            <label>Lote</label>
            <input type="text" name="lote" class="form-control" value="<?php echo $r['lote']; ?>" required>
        </div>

        <div class="col-md-4">
            <label>Fecha</label>
            <input type="date" name="fecha" class="form-control" value="<?php echo $r['fecha']; ?>" required>
        </div>

        <div class="col-md-3">
            <label>1ra</label>
            <input type="number" name="primera" id="primera" class="form-control"
                   value="<?php echo $r['primera']; ?>" oninput="calcular()" required>
        </div>

        <div class="col-md-3">
            <label>2da</label>
            <input type="number" name="segunda" id="segunda" class="form-control"
                   value="<?php echo $r['segunda']; ?>" oninput="calcular()" required>
        </div>

        <div class="col-md-3">
            <label>3ra</label>
            <input type="number" name="tercera" id="tercera" class="form-control"
                   value="<?php echo $r['tercera']; ?>" oninput="calcular()" required>
        </div>

        <div class="col-md-4">
            <label>Total cajas</label>
            <input type="number" name="total_cajas" id="total_cajas" class="form-control"
                   value="<?php echo $r['total_cajas']; ?>" readonly>
        </div>

        <div class="col-md-4">
            <label>Peso total (kg)</label>
            <input type="number" step="0.01" name="peso_total" class="form-control"
                   value="<?php echo $r['peso_total']; ?>" required>
        </div>

        <div class="col-md-4">
            <label>Costo total ($)</label>
            <input type="number" step="0.01" name="costo_total"
                   class="form-control" value="<?php echo $r['costo_total']; ?>" required>
        </div>

        <div class="col-md-12">
            <button class="btn btn-primary">Actualizar</button>
            <a href="panel_patron.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<script>
function calcular() {
    let p1 = parseInt(document.getElementById("primera").value) || 0;
    let p2 = parseInt(document.getElementById("segunda").value) || 0;
    let p3 = parseInt(document.getElementById("tercera").value) || 0;

    document.getElementById("total_cajas").value = p1 + p2 + p3;
}
</script>

</body>
</html>
