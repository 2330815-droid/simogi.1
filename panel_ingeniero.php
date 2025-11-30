<?php
session_start();
include "config.php";

// Verificar sesión
if (!isset($_SESSION["username"]) || $_SESSION["rol"] != "ingeniero") {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION["id_usuario"];

// Obtener notificaciones NO leídas
$noti_q = $conn->query("SELECT * FROM notificaciones WHERE id_usuario = $id_usuario AND leido = 0 ORDER BY fecha DESC");
$noti_count = $noti_q->num_rows;

// Obtener todas las notificaciones para el dropdown
$noti_all = $conn->query("SELECT * FROM notificaciones WHERE id_usuario = $id_usuario ORDER BY fecha DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel del Ingeniero - SIMOGI</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f3f4f6; }
.section-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    margin-bottom: 40px;
}
h2 { font-weight: bold; margin-bottom: 20px; }

/* dropdown de notificaciones */
.notis-box {
    width: 350px;
    max-height: 400px;
    overflow-y: auto;
}
</style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <span class="navbar-brand"><i class="bi bi-tools"></i> SIMOGI — Panel del Ingeniero</span>

        <div class="d-flex align-items-center">

            <!-- CAMPANITA -->
            <div class="dropdown me-3">
                <button class="btn btn-secondary position-relative" data-bs-toggle="dropdown">
                    <i class="bi bi-bell-fill"></i>
                    <?php if ($noti_count > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?php echo $noti_count; ?>
                    </span>
                    <?php endif; ?>
                </button>

                <div class="dropdown-menu dropdown-menu-end p-2 notis-box">
                    <h6 class="dropdown-header">Notificaciones</h6>

                    <?php 
                    if ($noti_all->num_rows == 0) {
                        echo "<p class='text-center text-muted'>Sin notificaciones</p>";
                    }

                    while ($n = $noti_all->fetch_assoc()) {
                        $leido = $n['leido'] ? "" : "fw-bold";
                        echo "
                        <div class='$leido border-bottom mb-2 pb-2'>
                            <small>{$n['fecha']}</small><br>
                            {$n['mensaje']}
                            <br>
                            <a href='notificacion_leida.php?id={$n['id']}' class='small text-primary'>Marcar como leída</a>
                        </div>";
                    }
                    ?>
                </div>
            </div>

            <a href="logout.php" class="btn btn-danger btn-sm">Cerrar sesión</a>
        </div>
    </div>
</nav>

<div class="container">

<!-- ===================================================== -->
<!-- FORMULARIO PARA CREAR REPORTES -->
<!-- ===================================================== -->
<div class="section-card">
    <h2><i class="bi bi-flag"></i> Crear Reporte para Patrón</h2>
    <form action="save_reporte_patron.php" method="POST" class="row g-3">
        <input type="hidden" name="id_creador" value="<?php echo $id_usuario; ?>">

        <div class="col-md-4">
            <select name="id_patron" class="form-select" required>
                <option value="">Seleccione patrón</option>
                <?php
                $q = $conn->query("SELECT * FROM usuarios WHERE rol='patron'");
                while ($p = $q->fetch_assoc()) {
                    echo "<option value='{$p['id']}'>{$p['username']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-md-2"><input type="text" name="tipo" class="form-control" placeholder="Tipo"></div>
        <div class="col-md-3"><input type="text" name="asunto" class="form-control" placeholder="Asunto" required></div>
        <div class="col-md-3"><textarea name="descripcion" class="form-control" placeholder="Descripción" required></textarea></div>
        <div class="col-md-12 mt-2"><button class="btn btn-primary w-100">Guardar Reporte</button></div>
    </form>
</div>

<!-- ===================================================== -->
<!-- LISTADO DE REPORTES CREADOS -->
<!-- ===================================================== -->
<div class="section-card">
    <h2><i class="bi bi-card-list"></i> Reportes Creados</h2>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Patrón</th>
                <th>Tipo</th>
                <th>Asunto</th>
                <th>Descripción</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Eliminar</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $q = $conn->query("
            SELECT r.id, u.username AS patron, r.tipo, r.asunto, r.descripcion, r.fecha, r.enterado
            FROM reportes_patron r
            LEFT JOIN usuarios u ON r.id_patron = u.id
            WHERE r.id_creador = $id_usuario
            ORDER BY r.fecha DESC
        ");

        while ($r = $q->fetch_assoc()) {

            // Estado del reporte
            if ($r['enterado'] == 1) {
                $estado = "<span class='badge bg-success'>Enterado</span>";
            } else {
                $estado = "<span class='badge bg-warning text-dark'>Pendiente</span>";
            }

            echo "<tr>
                    <td>{$r['id']}</td>
                    <td>{$r['patron']}</td>
                    <td>{$r['tipo']}</td>
                    <td>{$r['asunto']}</td>
                    <td>{$r['descripcion']}</td>
                    <td>{$r['fecha']}</td>
                    <td>$estado</td>
                    <td>
                        <a href='delete_reporte.php?id={$r['id']}'
                           class='btn btn-danger btn-sm'
                           onclick=\"return confirm('¿Seguro que desea eliminar este reporte?');\">
                           <i class='bi bi-trash'></i>
                        </a>
                    </td>
                  </tr>";
        }
        ?>
        </tbody>
    </table>
</div>

</div> <!-- container end -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
