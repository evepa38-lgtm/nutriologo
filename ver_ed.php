<?php
include("db.php");
$id = $_GET['id'];
$cliente = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente='$id'"));
$registros = mysqli_query($conexion, "SELECT * FROM bdevaluacion_dietetica WHERE id_cliente='$id' ORDER BY id_ed DESC");
$total = mysqli_num_rows($registros);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ver Evaluación Dietética</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>
<img src="ima/logo.png" class="logo-esquina">

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="evaluaciones.php"                 class="btn-opcion cerrar">Volver</a>
        <a href="b_dietetica.php"    class="btn-opcion">Buscar</a>
        <a href="inicio.php"               class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenido-altas">
    <div class="form-ficha">
        <h1 class="titulo-form">EVALUACIÓN DIETÉTICA</h1>
        <p class="estilo-auto-032">
            <strong><?php echo $cliente['nombre']; ?></strong> — <?php echo $total; ?> registro(s)
        </p>

        <?php if ($total === 0): ?>
            <p class="estilo-auto-033">No hay registros para este cliente.</p>
        <?php else: ?>
            <?php $num = $total; while($f = mysqli_fetch_assoc($registros)): ?>
            <div class="bloque-registro">
                <h3>Registro #<?php echo $num--; ?> &nbsp;|&nbsp; ID: <?php echo $f['id_ed']; ?></h3>
                <div class="fila"><label>Desayuno</label>   <input type="text" value="<?php echo $f['desayuno']; ?>"  disabled></div>
                <div class="fila"><label>Almuerzo</label>   <input type="text" value="<?php echo $f['almuerzo']; ?>"  disabled></div>
                <div class="fila"><label>Colación 1</label> <input type="text" value="<?php echo $f['colacion']; ?>"  disabled></div>
                <div class="fila"><label>Comida</label>     <input type="text" value="<?php echo $f['comida']; ?>"    disabled></div>
                <div class="fila"><label>Colación 2</label> <input type="text" value="<?php echo $f['colacion2']; ?>" disabled></div>
                <div class="fila"><label>Cena</label>       <input type="text" value="<?php echo $f['cena']; ?>"      disabled></div>
                <div class="fila"><label>Extras</label>     <input type="text" value="<?php echo $f['extras']; ?>"    disabled></div>
            </div>
            <?php endwhile; ?>
        <?php endif; ?>

        <div class="fila-boton">
            <a href="b_dietetica.php" class="btn-actualizar">← Volver</a>
        </div>
    </div>
</div>

<script>
function toggleMenu() {
    var menu = document.getElementById("sidebar"), boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}
</script>
</body>
</html>