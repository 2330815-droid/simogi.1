<?php
session_start();
include "config.php";

// Validar sesión del patrón
if (!isset($_SESSION["username"]) || $_SESSION["rol"] != "patron") {
    header("Location: login.php");
    exit();
}

$id_patron = intval($_SESSION["id_usuario"]); // ID del patrón logueado
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel del Patrón - SIMOGI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
html { scroll-behavior: smooth; }
body { background-color: #f3f4f6; }

/* Sidebar */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 240px;
    height: 100%;
    background: #1f2937;
    padding-top: 20px;
    color: white;
    overflow-y: auto;
}
.sidebar h3 { text-align: center; margin-bottom: 20px; font-weight: bold; }
.sidebar a {
    display: block;
    padding: 12px 20px;
    color: #d1d5db;
    text-decoration: none;
    font-size: 15px;
    transition: 0.2s;
}
.sidebar a:hover { background: #374151; color: #fff; }
.menu-item:hover { padding-left:25px; }
.dropdown-btn.active i.bi-caret-down-fill { transform: rotate(180deg); transition: transform 0.3s; }

/* Content */
.content { margin-left: 260px; padding: 20px; }
.section-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    margin-bottom: 40px;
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

/* Dropdown */
.dropdown-container {
    max-height: 0;
    overflow: hidden;
    background-color: #2d3748;
    transition: max-height 0.3s ease, padding 0.3s ease;
}
.dropdown-container a {
    padding: 10px 20px;
    font-size: 14px;
    color: #d1d5db;
    display: block;
    transition: background 0.3s;
}
.dropdown-container a:hover { background: #4b5563; color: #fff; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h3><i class="bi bi-tree-fill"></i> SIMOGI</h3>
    <a href="#fertilizantes" class="menu-item"><i class="bi bi-exclamation-triangle"></i> Alertas</a>
    <a href="#insumos" class="menu-item"><i class="bi bi-box-seam"></i> Insumos</a>

    <a href="javascript:void(0)" class="menu-item dropdown-btn"><i class="bi bi-box"></i> Cortes <i class="bi bi-caret-down-fill float-end"></i></a>
    <div class="dropdown-container">
        <a href="#cortes">Registrar corte</a>
        <a href="#lista_cortes">Lista de cortes</a>
    </div>

    <a href="#encargados" class="menu-item"><i class="bi bi-person-badge"></i> Encargados</a>
    <a href="#areas" class="menu-item"><i class="bi bi-aspect-ratio"></i> Cálculo áreas</a>

    <a href="javascript:void(0)" class="menu-item dropdown-btn"><i class="bi bi-flag"></i> Reportes <i class="bi bi-caret-down-fill float-end"></i></a>
    <div class="dropdown-container">
        <a href="#reportes">Crear reporte</a>
        <a href="#recibidos">Reportes recibidos</a>
    </div>

    <a href="#tareas" class="menu-item"><i class="bi bi-list-task"></i> Tareas</a>

    <hr class="text-white">
    <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a>
</div>

<!-- Contenido -->
<div class="content">

<nav class="navbar navbar-dark bg-dark mb-4 rounded">
    <div class="container-fluid">
        <span class="navbar-brand"><i class="bi bi-person-circle"></i> Bienvenido <?= $_SESSION["username"] ?></span>
    </div>
</nav>

<!-- ========================================================= -->
<!-- Fertilizantes -->
<div id="fertilizantes" class="section-card">
<h2><i class="bi bi-exclamation-triangle-fill text-danger"></i> Alertas de Fertilizantes</h2>
<?php
$alertas=$conn->query("SELECT * FROM fertilizantes WHERE id_patron=$id_patron AND cantidad_actual<=minimo");
if($alertas && $alertas->num_rows>0){
    while($a=$alertas->fetch_assoc()){
        echo "<div class='alerta'><i class='bi bi-box-seam text-danger'></i> Fertilizante <b>{$a['nombre']}</b> en nivel crítico: Cantidad actual: <b>{$a['cantidad_actual']} {$a['tipo_medida']}</b> (mínimo: {$a['minimo']} {$a['tipo_medida']}) — Precio: <b>\${$a['precio']}</b></div>";
    }
}else{ echo "<p class='text-success'>No hay alertas ✔️</p>"; }
?>
<form action="save_fertilizante.php" method="POST" class="row g-3 mt-4">
    <h5>Nuevo fertilizante</h5>
    <div class="col-md-3"><input type="text" name="nombre" class="form-control" placeholder="Nombre" required></div>
    <div class="col-md-2"><input type="number" step="0.01" name="precio" class="form-control" placeholder="Precio" required></div>
    <div class="col-md-2"><select name="tipo_medida" class="form-control" required><option value="ml">ml</option><option value="kg">kg</option></select></div>
    <div class="col-md-2"><input type="number" step="0.01" name="cantidad" class="form-control" placeholder="Cantidad actual" required></div>
    <div class="col-md-2"><input type="number" step="0.01" name="minimo" class="form-control" placeholder="Mínimo" required></div>
    <div class="col-md-1"><button class="btn btn-primary w-100">Guardar</button></div>
</form>
<table class="table table-striped table-bordered mt-3">
<thead class="table-dark"><tr><th>#</th><th>Nombre</th><th>Precio</th><th>Cantidad</th><th>Unidad</th><th>Mínimo</th><th>Acciones</th></tr></thead>
<tbody>
<?php
$counter=1;
$q=$conn->query("SELECT * FROM fertilizantes WHERE id_patron=$id_patron");
while($r=$q->fetch_assoc()){
    $precio_form=number_format($r['precio'],2);
    $cantidad_form=number_format($r['cantidad_actual'],2);
    $minimo_form=number_format($r['minimo'],2);
    echo "<tr>
            <td>{$counter}</td>
            <td>".htmlspecialchars($r['nombre'])."</td>
            <td>\${$precio_form}</td>
            <td>{$cantidad_form}</td>
            <td>{$r['tipo_medida']}</td>
            <td>{$minimo_form}</td>
            <td>
                <a href='edit_fertilizante.php?id={$r['id']}' class='btn btn-warning btn-sm'><i class='bi bi-pencil-square'></i></a>
                <a href='delete_fertilizante.php?id={$r['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"¿Eliminar?\")'><i class='bi bi-trash'></i></a>
            </td>
          </tr>";
    $counter++;
}
?>
</tbody>
</table>
</div>

<!-- ========================================================= -->
<!-- Insumos -->
<div id="insumos" class="section-card">
<h2><i class="bi bi-box-seam"></i> Insumos</h2>

<form action="save_insumo.php" method="POST" class="row g-3">
    <input type="hidden" name="id_patron" value="<?= $id_patron ?>">
    <div class="col-md-4">
        <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
    </div>
    <div class="col-md-3">
        <input type="number" name="cantidad" class="form-control" placeholder="Cantidad comprada" required>
    </div>
    <div class="col-md-3">
        <input type="number" step="0.01" name="precio" class="form-control" placeholder="Precio $" required>
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100">Guardar</button>
    </div>
</form>

<table class="table table-striped table-bordered mt-3">
<thead class="table-dark">
<tr>
    <th>#</th>
    <th>Nombre</th>
    <th>Cantidad disponible / Total</th>
    <th>Precio</th>
    <th>Acciones</th>
</tr>
</thead>
<tbody>
<?php
$counter = 1;
$q = $conn->query("SELECT * FROM insumos WHERE id_patron=$id_patron");
while ($r = $q->fetch_assoc()) {
    echo "<tr>
            <td>{$counter}</td>
            <td>".htmlspecialchars($r['nombre'])."</td>
            <td>{$r['cantidad_actual']} / {$r['cantidad_total']}</td>
            <td>\${$r['precio']}</td>
            <td>
                <a href='delete_insumo.php?id={$r['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"¿Eliminar insumo?\")'>Eliminar</a>
            </td>
          </tr>";
    $counter++;
}
?>
</tbody>
</table>
</div>

<!-- ========================================================= -->
<!-- RESUMEN DE GANANCIA -->
<div class="section-card mt-4">
<h2><i class="bi bi-cash-stack"></i> Resumen de Ganancia</h2>

<?php
// Total invertido en fertilizantes
$fert_sum_q = $conn->query("
    SELECT SUM(cantidad_actual * precio) AS total_fertilizantes
    FROM fertilizantes
    WHERE id_patron=$id_patron
");
$fert_total = $fert_sum_q->fetch_assoc()['total_fertilizantes'] ?? 0;

// Total invertido en insumos (usar cantidad_total para inversión)
$insumos_sum_q = $conn->query("
    SELECT SUM(cantidad_total * precio) AS total_insumos
    FROM insumos
    WHERE id_patron=$id_patron
");
$insumos_total = $insumos_sum_q->fetch_assoc()['total_insumos'] ?? 0;

// Total ingresos por cortes
$cortes_sum_q = $conn->query("
    SELECT SUM(costo_total) AS total_ingresos
    FROM cortes
    WHERE id_patron=$id_patron
");
$total_ingresos = $cortes_sum_q->fetch_assoc()['total_ingresos'] ?? 0;

// Ganancia neta = ingresos - inversión
$ganancia = $total_ingresos - ($fert_total + $insumos_total);
?>

<ul>
    <li><b>Total fertilizantes (invertido):</b> $<?= number_format($fert_total,2) ?></li>
    <li><b>Total insumos (invertido):</b> $<?= number_format($insumos_total,2) ?></li>
    <li><b>Total inversión:</b> $<?= number_format($fert_total + $insumos_total,2) ?></li>
    <li><b>Total ingresos por cortes:</b> $<?= number_format($total_ingresos,2) ?></li>
    <li class="text-success"><b>Ganancia neta:</b> $<?= number_format($ganancia,2) ?></li>
</ul>
</div>


<!-- ========================================================= -->
<!-- TABLA CORTES -->
<!-- ========================================================= -->
<div class="section-card">
    <h2><i class="bi bi-scissors"></i> Cortes</h2>

    <form action="save_corte.php" method="POST" class="row g-3">
        <input type="hidden" name="id_patron" value="<?php echo $id_patron; ?>">

        <div class="col-md-3">
            <input type="text" name="lote" class="form-control" placeholder="Lote" required>
        </div>

        <div class="col-md-3">
            <input type="date" name="fecha" class="form-control" required>
        </div>

        <div class="col-md-2">
            <input type="number" name="primera" id="primera" class="form-control" placeholder="1ra" required oninput="calcularTotalCajas()">
        </div>

        <div class="col-md-2">
            <input type="number" name="segunda" id="segunda" class="form-control" placeholder="2da" required oninput="calcularTotalCajas()">
        </div>

        <div class="col-md-2">
            <input type="number" name="tercera" id="tercera" class="form-control" placeholder="3ra" required oninput="calcularTotalCajas()">
        </div>

        <!-- Total de cajas (automático) -->
        <div class="col-md-3">
            <input type="number" name="total_cajas" id="total_cajas" class="form-control" placeholder="Total de cajas" readonly>
        </div>

        <!-- Costo total (editable manual) -->
        <div class="col-md-3">
            <input type="number" step="0.01" name="costo_total" class="form-control" placeholder="Costo total ($)" required>
        </div>

        <div class="col-md-3">
            <input type="number" step="0.01" name="peso_total" class="form-control" placeholder="Peso total (kg)" required>
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary w-100">Registrar</button>
        </div>
    </form>
</div>

<script>
function calcularTotalCajas() {
    let p1 = parseInt(document.getElementById("primera").value) || 0;
    let p2 = parseInt(document.getElementById("segunda").value) || 0;
    let p3 = parseInt(document.getElementById("tercera").value) || 0;

    let totalCajas = p1 + p2 + p3;
    document.getElementById("total_cajas").value = totalCajas;
}
</script>

<!-- ========================================================= -->
<!-- LISTA DE CORTES -->
<!-- ========================================================= -->
<div class="section-card mt-4">
    <h2><i class="bi bi-table"></i> Lista de cortes</h2>

    <table class="table table-striped table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Lote</th>
                <th>Fecha</th>
                <th>1ra</th>
                <th>2da</th>
                <th>3ra</th>
                <th>Total Cajas</th>
                <th>Peso (kg)</th>
                <th>Costo Total ($)</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $counter = 1;
        $q = $conn->query("SELECT * FROM cortes WHERE id_patron=$id_patron ORDER BY id DESC");

        if ($q && $q->num_rows > 0) {
            while ($r = $q->fetch_assoc()) {
                echo "
                <tr>
                    <td>{$counter}</td>
                    <td>{$r['lote']}</td>
                    <td>{$r['fecha']}</td>
                    <td>{$r['primera']}</td>
                    <td>{$r['segunda']}</td>
                    <td>{$r['tercera']}</td>
                    <td>{$r['total_cajas']}</td>
                    <td>{$r['peso_total']}</td>
                    <td>$ {$r['costo_total']}</td>
                    <td>
                        <a href='edit_corte.php?id={$r['id']}' class='btn btn-warning btn-sm'>Editar</a>
                        <a href='delete_corte.php?id={$r['id']}' 
                           class='btn btn-danger btn-sm'
                           onclick='return confirm(\"¿Eliminar este corte?\")'>
                            Eliminar
                        </a>
                    </td>
                </tr>";
                $counter++;
            }
        } else {
            echo "<tr><td colspan='10' class='text-center'>No hay cortes registrados</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>


<!-- ========================================================= -->
<!-- ENCARGADOS -->
<!-- ========================================================= -->
<div class="section-card">
    <h2><i class="bi bi-person-badge"></i> Encargados</h2>

<form action="save_encargado.php" method="POST" class="row g-3">
    <input type="hidden" name="id_patron" value="<?php echo $id_patron; ?>">
    <div class="col-md-4"><input type="text" name="nombre" class="form-control" placeholder="Nombre" required></div>
    <div class="col-md-4"><input type="text" name="telefono" class="form-control" placeholder="Teléfono" required></div>
    <div class="col-md-4"><input type="password" name="password" class="form-control" placeholder="Contraseña" required></div>
    <div class="col-md-12 mt-2"><button class="btn btn-primary w-100">Registrar Encargado</button></div>
</form>

<table class="table table-striped table-bordered mt-3">
<thead class="table-dark"><tr><th>#</th><th>Nombre</th><th>Teléfono</th></tr></thead>
<tbody>
<?php
$counter = 1;
$q = $conn->query("SELECT * FROM encargados WHERE id_patron=$id_patron");

while ($r = $q->fetch_assoc()) {
    echo "<tr>
            <td>{$counter}</td>
            <td>{$r['nombre']}</td>
            <td>{$r['telefono']}</td>
          </tr>";
    $counter++;
}
?>
</tbody>
</table>
<form action="delete_encargados.php" method="POST" class="mt-3">
    <button type="submit" class="btn btn-danger w-100">
        <i class="bi bi-trash-fill"></i> Borrar encargados
    </button>
</form>


</div>


<!-- ========================================================= -->
<!-- ÁREAS CON CÁLCULO DE PLANTAS -->
<!-- ========================================================= -->
<div class="section-card">
<h2><i class="bi bi-aspect-ratio"></i> Medidas de área y cálculo de plantas por bordo</h2>
<form action="save_area.php" method="POST" class="row g-3">
    <input type="hidden" name="id_patron" value="<?php echo $id_patron; ?>">
    <div class="col-md-4"><input type="text" name="lugar" class="form-control" placeholder="Lugar" required></div>
    <div class="col-md-2"><input type="number" step="0.01" name="largo" class="form-control" placeholder="Largo (m)" required></div>
    <div class="col-md-2"><input type="number" step="0.01" name="ancho" class="form-control" placeholder="Ancho (m)" required></div>
    <div class="col-md-2"><input type="number" step="0.01" name="distancia" class="form-control" placeholder="Distancia entre plantas (m)" required></div>
    <div class="col-md-2"><input type="number" name="metros" class="form-control" placeholder="Cantidad de bordos" required></div>
    <div class="col-md-12 mt-2"><button class="btn btn-primary w-100">Calcular Plantas</button></div>
</form>

<table class="table table-striped table-bordered mt-3">
<thead class="table-dark"><tr><th>#</th><th>Lugar</th><th>Largo (m)</th><th>Ancho (m)</th><th>Distancia (m)</th><th>Bordos</th><th>Plantas aprox.</th></tr></thead>
<tbody>
<?php
$counter = 1;
$q = $conn->query("SELECT * FROM areas WHERE id_patron=$id_patron");

while ($r = $q->fetch_assoc()) {
    $largo = floatval($r['largo']);
    $ancho = floatval($r['ancho']);
    $distancia = floatval($r['distancia']);
    $bordos = intval($r['metros']);

    $plantas = ($distancia > 0) ? intval(round(($largo * $ancho) / pow($distancia, 2) * 2 * $bordos)) : 0;

    echo "<tr>
            <td>{$counter}</td>
            <td>{$r['lugar']}</td>
            <td>{$largo}</td>
            <td>{$ancho}</td>
            <td>{$distancia}</td>
            <td>{$bordos}</td>
            <td>{$plantas}</td>
          </tr>";
    $counter++;
}
?>
</tbody>
</table>
<form action="delete_plantas.php" method="POST" class="mt-3">
    <button type="submit" class="btn btn-danger w-100">
        <i class="bi bi-trash-fill"></i> Borrar plantas estimadas
    </button>
</form>

<?php
if (isset($_GET['plantas'])) {
    $plantas_totales = intval($_GET['plantas']);
    echo "<div class='alert alert-success mt-3'>
            Plantas estimadas: <b>$plantas_totales</b>
          </div>";
}

?>
</div>

<!-- ========================================================= -->
<!-- REPORTES -->
<!-- ========================================================= -->
<div class="section-card">
<h2><i class="bi bi-flag"></i> Reportes</h2>

<form action="save_reporte.php" method="POST" class="row g-3">
    <input type="hidden" name="id_patron" value="<?php echo $id_patron; ?>">
    <div class="col-md-4"><input type="text" name="asunto" class="form-control" placeholder="Asunto" required></div>
    <div class="col-md-6"><textarea name="descripcion" class="form-control" placeholder="Descripción" required></textarea></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Guardar</button></div>
</form>

<table class="table table-striped table-bordered mt-3">
<thead class="table-dark"><tr><th>#</th><th>Asunto</th><th>Descripción</th></tr></thead>
<tbody>
<?php
$counter = 1;
$q = $conn->query("SELECT * FROM reportes WHERE id_patron=$id_patron");

while ($r = $q->fetch_assoc()) {
    echo "<tr>
            <td>{$counter}</td>
            <td>{$r['asunto']}</td>
            <td>{$r['descripcion']}</td>
          </tr>";
    $counter++;
}
?>
</tbody>
</table>
</div>
<!-- ========================================================= -->
<!-- TAREAS -->
<!-- ========================================================= -->
<div class="section-card">
<h2><i class="bi bi-list-task"></i> Tareas asignadas</h2>

<form action="save_tarea.php" method="POST" class="row g-3">
    <input type="hidden" name="id_patron" value="<?php echo $id_patron; ?>">

    <div class="col-md-4">
        <select name="encargado_id" class="form-select" required>
            <option value="">Seleccione encargado</option>
            <?php
            $encs = $conn->query("SELECT * FROM encargados WHERE id_patron=$id_patron");
            while ($e = $encs->fetch_assoc()) {
                echo "<option value='{$e['id']}'>{$e['nombre']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="col-md-4">
        <input type="text" name="titulo" class="form-control" placeholder="Título" required>
    </div>

    <div class="col-md-4">
        <input type="text" name="descripcion" class="form-control" placeholder="Descripción" required>
    </div>

    <div class="col-md-12 mt-2">
        <button class="btn btn-primary w-100">Asignar tarea</button>
    </div>
</form>

<table class="table table-striped table-bordered mt-3">
<thead class="table-dark">
<tr>
    <th>#</th>
    <th>Encargado</th>
    <th>Título</th>
    <th>Descripción</th>
    <th>Fecha</th>
    <th>Estado</th>
</tr>
</thead>

<tbody>
<?php
$counter = 1;

$q = $conn->query("
    SELECT t.id, e.nombre AS encargado, t.titulo, t.descripcion, t.fecha, t.completada
    FROM tareas t
    LEFT JOIN encargados e ON t.encargado_id = e.id
    WHERE t.id_patron=$id_patron
");

while ($r = $q->fetch_assoc()) {

    // Mostrar estado
    $estado = ($r['completada'] == 1)
        ? "<span class='badge bg-success'>Completada</span>"
        : "<span class='badge bg-warning text-dark'>Pendiente</span>";

    echo "<tr>
            <td>{$counter}</td>
            <td>{$r['encargado']}</td>
            <td>{$r['titulo']}</td>
            <td>{$r['descripcion']}</td>
            <td>{$r['fecha']}</td>
            <td>{$estado}</td>
          </tr>";

    $counter++;
}
?>
</tbody>
</table>

</div>

<div class="section-card">
    <h2><i class="bi bi-flag-fill"></i> Reportes Recibidos</h2>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Ingeniero</th>
                <th>Tipo</th>
                <th>Asunto</th>
                <th>Descripción</th>
                <th>Fecha</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $q = $conn->query("
            SELECT r.id, r.id_creador, u.username AS ingeniero, 
                   r.tipo, r.asunto, r.descripcion, r.fecha, r.enterado
            FROM reportes_patron r
            LEFT JOIN usuarios u ON r.id_creador = u.id
            WHERE r.id_patron = $id_patron
            ORDER BY r.fecha DESC
        ");

        while ($r = $q->fetch_assoc()) {

            // Estado
            if ($r['enterado'] == 1) {
                $estado = "<span class='badge bg-success'>Enterado</span>";
            } else {
                $estado = "
                    <a href='marcar_enterado.php?id={$r['id']}&id_ing={$r['id_creador']}'
                       class='btn btn-primary btn-sm'
                       onclick=\"return confirm('¿Marcar este reporte como enterado?');\">
                       Marcar como enterado
                    </a>
                ";
            }

            echo "<tr>
                    <td>{$r['id']}</td>
                    <td>{$r['ingeniero']}</td>
                    <td>{$r['tipo']}</td>
                    <td>{$r['asunto']}</td>
                    <td>{$r['descripcion']}</td>
                    <td>{$r['fecha']}</td>
                    <td>$estado</td>
                  </tr>";
        }
        ?>
        </tbody>
    </table>
</div>

</div>

<script>
// Dropdown
document.querySelectorAll(".dropdown-btn").forEach(function(btn){
    btn.addEventListener("click",function(){
        this.classList.toggle("active");
        var dropdown=this.nextElementSibling;
        if(dropdown.style.maxHeight){
            dropdown.style.maxHeight=null;
            dropdown.style.paddingTop="0px";
            dropdown.style.paddingBottom="0px";
        }else{
            dropdown.style.display="block";
            dropdown.style.paddingTop="5px";
            dropdown.style.paddingBottom="5px";
            dropdown.style.maxHeight=dropdown.scrollHeight+"px";
        }
    });
});
// Scroll suave con apertura automática de dropdown
document.querySelectorAll(".sidebar a[href^='#']").forEach(function(link){
    link.addEventListener("click",function(e){
        e.preventDefault();
        var target=document.querySelector(this.getAttribute("href"));
        if(target){
            var parentDropdown=target.closest(".dropdown-container");
            if(parentDropdown){
                var btn=parentDropdown.previousElementSibling;
                if(btn && !btn.classList.contains("active")) btn.click();
            }
            target.scrollIntoView({behavior:"smooth",block:"start"});
        }
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
