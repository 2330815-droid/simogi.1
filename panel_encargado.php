<?php
session_start();
if (!isset($_SESSION["username"]) || $_SESSION["rol"] != "encargado") {
    header("Location: login.php");
    exit();
}

include "config.php";

// ID del encargado
$id_enc = isset($_SESSION["id_usuario"]) ? intval($_SESSION["id_usuario"]) : 0;
if ($id_enc === 0) {
    die("Error: ID de usuario no definido en la sesión.");
}

// ID del patrón al que pertenece el encargado (guardar en sesión al hacer login)
$patron_id = isset($_SESSION["id_patron"]) ? intval($_SESSION["id_patron"]) : 0;
if ($patron_id === 0) {
    die("Error: ID del patrón no definido en la sesión.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Encargado - SIMOGI</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body { background-color: #f3f4f6; }
    .section-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    h2 { font-weight: bold; margin-bottom: 20px; }
    .alerta {
        background-color: #ffdddd;
        padding: 15px;
        border-left: 5px solid red;
        border-radius: 5px;
        margin-bottom: 20px;
        font-weight: bold;
    }
</style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <span class="navbar-brand"><i class="bi bi-person-circle"></i> SIMOGI — Panel Encargado</span>
        <a href="logout.php" class="btn btn-danger btn-sm">Cerrar sesión</a>
    </div>
</nav>

<div class="container">

<h2>Bienvenido, <?php echo htmlspecialchars($_SESSION["username"]); ?></h2>

<!-- ===================== ALERTAS FERTILIZANTES ====================== -->
<div class="section-card">
    <h4><i class="bi bi-exclamation-triangle-fill text-danger"></i> Alertas de Fertilizantes</h4>

    <?php
    $alertas = $conn->query("SELECT * FROM fertilizantes WHERE cantidad_actual < minimo AND id_patron = $patron_id");

    if ($alertas && $alertas->num_rows > 0) {
        while ($f = $alertas->fetch_assoc()) {
            echo "
            <div class='alerta'>
                <i class='bi bi-bell-fill'></i>
                El fertilizante <b>".htmlspecialchars($f['nombre'])."</b> está por agotarse.<br>
                Cantidad actual: <b>{$f['cantidad_actual']}</b> / Mínimo requerido: <b>{$f['minimo']}</b>
            </div>";
        }
    } else {
        echo "<p class='text-success'>No hay alertas de fertilizantes ✔️</p>";
    }
    ?>
</div>

<!-- ======================== ALERTAS INSUMOS ========================== -->
<div class="section-card">
    <h4><i class="bi bi-box-seam"></i> Alertas de Insumos</h4>

    <?php
    $alertas_insumos = $conn->query("SELECT * FROM insumos WHERE cantidad < minimo AND id_patron = $patron_id");

    if ($alertas_insumos && $alertas_insumos->num_rows > 0) {
        while ($i = $alertas_insumos->fetch_assoc()) {
            echo "
            <div class='alerta'>
                <i class='bi bi-bell-fill'></i>
                El insumo <b>".htmlspecialchars($i['nombre'])."</b> tiene poca existencia.<br>
                Cantidad actual: <b>{$i['cantidad']}</b> / Mínimo requerido: <b>{$i['minimo']}</b>
            </div>";
        }
    } else {
        echo "<p class='text-success'>No hay alertas de insumos ✔️</p>";
    }
    ?>
</div>

<!-- ===================== TOMAR FERTILIZANTES ====================== -->
<div class="section-card">
    <h4><i class="bi bi-droplet-half"></i> Tomar Fertilizantes</h4>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Cantidad actual</th>
                <th>Medida</th>
                <th>Tomar</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $fert = $conn->query("SELECT * FROM fertilizantes WHERE id_patron = $patron_id");

        if ($fert && $fert->num_rows > 0) {
            $n = 1;
            while ($f = $fert->fetch_assoc()) {
                echo "
                <tr>
                    <td>$n</td>
                    <td>".htmlspecialchars($f['nombre'])."</td>
                    <td>{$f['cantidad_actual']}</td>
                    <td>{$f['tipo_medida']}</td>
                    <td>
                        <form action='tomar_fertilizante.php' method='POST' class='d-flex'>
                            <input type='hidden' name='id' value='{$f['id']}'>
                            <input type='number' step='0.01' name='cantidad' 
                                   class='form-control form-control-sm' 
                                   placeholder='Cantidad a tomar' required>
                            <button class='btn btn-primary btn-sm ms-2'>
                                <i class='bi bi-box-arrow-down'></i>
                            </button>
                        </form>
                    </td>
                </tr>";
                $n++;
            }
        } else {
            echo "<tr><td colspan='5' class='text-center'>No hay fertilizantes registrados</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<!-- ========================== TAREAS ASIGNADAS ======================== -->
<div class="section-card">
    <h4><i class="bi bi-list-task"></i> Mis Tareas</h4>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Descripción</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>

        <?php
        $q = $conn->query("SELECT * FROM tareas WHERE encargado_id = $id_enc");

        if ($q && $q->num_rows > 0) {
            while ($t = $q->fetch_assoc()) {

                $completada = intval($t["completada"]);
                $estado = $completada === 1
                    ? "<span class='badge bg-success'>Completada</span>"
                    : "<span class='badge bg-warning text-dark'>Pendiente</span>";

                $boton = $completada === 0
                    ? "<a href='marcar_completa.php?id={$t['id']}' class='btn btn-success btn-sm'>Marcar completada</a>"
                    : "<span class='text-muted'>✔ Sin acción</span>";

                echo "
                <tr>
                    <td>{$t['id']}</td>
                    <td>".htmlspecialchars($t['titulo'])."</td>
                    <td>".htmlspecialchars($t['descripcion'])."</td>
                    <td>{$t['fecha']}</td>
                    <td>{$estado}</td>
                    <td>{$boton}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='6' class='text-center'>No hay tareas asignadas</td></tr>";
        }
        ?>

        </tbody>
    </table>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
        