<?php
include("db.php");
$q_p = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM bdhistorial_citas WHERE pendiente=1");
$r_p = mysqli_fetch_assoc($q_p);
$tot_p = $r_p['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <link href="eu.css" rel="stylesheet" type="text/css">
    <meta charset="utf-8">
    <title>Citas</title></head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="home.php"           class="btn-opcion cerrar">Inicio</a>
        <a href="solicitudes.php"    class="btn-opcion">🔔 Solicitudes<?php if($tot_p>0) echo " (".$tot_p.")"; ?></a>
        <a href="alta_cita.php"      class="btn-opcion">Registrar cita</a>
        <a href="b_citas.php"        class="btn-opcion">Gestionar citas</a>
        <a href="panel_horario.php"  class="btn-opcion">Panel de horario</a>
        <a href="historial_citas.php" class="btn-opcion">Historial</a>
        <a href="inicio.php"         class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="main-container">
    <img src="ima/logo.png" class="imagen_logo"/><br>
    <h1>Gestión de Citas</h1>

    <div class="tarjetas-citas">
        <div class="card card-solicitudes <?php if($tot_p>0) echo 'card-pendiente'; ?>" onclick="irSolicitudes()">
            🔔 Solicitudes
            <?php if ($tot_p > 0): ?>
                <span class="estilo-auto-009"><?php echo $tot_p; ?></span>
            <?php endif; ?>
        </div>
        <div class="card" onclick="irAlta()">
            📅 Registrar cita
        </div>
        <div class="card" onclick="irPanel()">
            🗓️ Panel de horario
        </div>
        <div class="card" onclick="irBuscar()">
            🔍 Ver / Modificar citas
        </div>
        <div class="card" onclick="irHistorial()">
            📜 Historial
        </div>
    </div>
    <br><br>
    <a href="home.php" class="btn-opcion1">Volver</a>
</div>

<script>
function toggleMenu() {
    var menu = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}
function irAlta()      { window.location.href = "alta_cita.php"; }
function irPanel()     { window.location.href = "panel_horario.php"; }
function irBuscar()    { window.location.href = "b_citas.php"; }
function irHistorial() { window.location.href = "historial_citas.php"; }
function irSolicitudes() { window.location.href = "solicitudes.php"; }
</script>
</body>
</html>
