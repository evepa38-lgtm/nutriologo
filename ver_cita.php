<?php
include("db.php");

$id = isset($_GET['id']) ? $_GET['id'] : '';

$sql = "SELECT c.*, cl.nombre, cl.celular, p.descripcion AS plan_desc, p.precio
        FROM bdcitas c
        LEFT JOIN dbclientes cl ON c.id_cliente = cl.id_cliente
        LEFT JOIN bdplanes p ON c.id_plan = p.id_plan
        WHERE c.id_cita = '$id'";
$f = mysqli_fetch_assoc(mysqli_query($conexion, $sql));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Detalle de Cita</title>
    <link rel="stylesheet" href="eu.css"></head>
<body>
<img src="ima/logo.png" class="logo-esquina">

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="b_citas.php" class="btn-opcion cerrar">Volver</a>
        <a href="home.php"    class="btn-opcion cerrar">Inicio</a>
        <a href="inicio.php"  class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<form class="form-cita-ver">
    <h1 class="titulo-cita">DETALLE DE CITA</h1>

    <?php if ($f): ?>

    <h3 class="seccion-titulo">Información del cliente</h3>

    <div class="fila-form">
        <label>Cliente</label>
        <input type="text" value="[<?php echo $f['id_cliente']; ?>] <?php echo $f['nombre']; ?>" disabled>
    </div>

    <div class="fila-form">
        <label>Celular</label>
        <input type="text" value="<?php echo $f['celular']; ?>" disabled>
    </div>

    <h3 class="seccion-titulo">Detalles de la cita</h3>

    <div class="fila-doble-form">
        <div class="fila-form">
            <label>Fecha</label>
            <input type="text" value="<?php echo $f['fecha']; ?>" disabled>
        </div>
        <div class="fila-form">
            <label>Hora</label>
            <input type="text" value="<?php echo date('g:i A', strtotime($f['hora'])); ?>" disabled>
        </div>
    </div>

    <div class="fila-form">
        <label>Duración</label>
        <input type="text" value="<?php echo $f['duracion']; ?> minutos" disabled>
    </div>

    <div class="fila-form">
        <label>Motivo</label>
        <input type="text" value="<?php echo $f['motivo']; ?>" disabled>
    </div>

    <h3 class="seccion-titulo">Plan contratado</h3>

    <div class="fila-form">
        <label>Plan</label>
        <input type="text" value="<?php echo $f['plan_desc']; ?>" disabled>
    </div>

    <div class="fila-form">
        <label>Precio</label>
        <input type="text" value="$<?php echo number_format($f['precio'],2); ?>" disabled>
    </div>

    <?php else: ?>
        <p class="estilo-auto-016">Cita no encontrada.</p>
    <?php endif; ?>

    <div class="botones-form">
        <a href="b_citas.php" class="btn-form-volver">← Volver</a>
    </div>
</form>

<script>
function toggleMenu() {
    var menu = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}
</script>

</body>
</html>
