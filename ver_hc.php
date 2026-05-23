<?php
include("db.php");
$id = $_GET['id'];
$sql = "SELECT h.*, e.descripcion AS estres_desc, hb.alcohol, hb.tabaco
        FROM bdhistorial_clinico h
        LEFT JOIN bdestres e ON h.id_estres = e.id_estres
        LEFT JOIN bdhabitos hb ON h.id_habitos = hb.id_habitos
        WHERE h.id_cliente = '$id'";
$resultado = mysqli_query($conexion, $sql);
$f = mysqli_fetch_assoc($resultado);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ver Historial Clínico</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>
<img src="ima/logo.png" class="logo-esquina">
<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="bh.php" class="btn-opcion cerrar">Volver</a>
        <a href="bh.php" class="btn-opcion">Buscar</a>
        <a href="inicio.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenido-altas">
    <form class="form-ficha">
        <h1 class="titulo-form">HISTORIAL CLÍNICO</h1>

        <?php if ($f): ?>
        <div class="fila"><label>ID Historial</label>     <input type="text" value="<?php echo $f['id_historial']; ?>" disabled></div>
        <div class="fila"><label>ID Cliente</label>       <input type="text" value="<?php echo $f['id_cliente']; ?>" disabled></div>
        <div class="fila"><label>Fecha</label>             <input type="text" value="<?php echo $f['fecha']; ?>" disabled></div>
        <div class="fila"><label>Horas de sueño</label>   <input type="text" value="<?php echo $f['hora_sueno']; ?>" disabled></div>
        <div class="fila"><label>Nivel de estrés</label>  <input type="text" value="<?php echo $f['estres_desc']; ?>" disabled></div>
        <div class="fila"><label>Actividad física</label> <input type="text" value="<?php echo $f['actividad_fisica']; ?>" disabled></div>
        <div class="fila"><label>Hábitos</label>          <input type="text" value="<?php echo $f['alcohol'].' / '.$f['tabaco']; ?>" disabled></div>
        <div class="fila"><label>Alergias</label>         <input type="text" value="<?php echo $f['alergias']; ?>" disabled></div>
        <div class="fila"><label>Intolerancia</label>     <input type="text" value="<?php echo $f['intolerancia']; ?>" disabled></div>
        <div class="fila"><label>Cirugías recientes</label>  <input type="text" value="<?php echo $f['cirugias_recientes']; ?>" disabled></div>
        <div class="fila"><label>Lesiones recientes</label>  <input type="text" value="<?php echo $f['lesiones_recientes']; ?>" disabled></div>
        <div class="fila"><label>Última desparasitación</label> <input type="text" value="<?php echo $f['ult_desparasitadas']; ?>" disabled></div>
        <?php else: ?>
        <p class="estilo-auto-033">No hay historial registrado para este cliente.</p>
        <?php endif; ?>

        <div class="fila-boton">
            <a href="bh.php" class="btn-actualizar">← Volver</a>
        </div>
    </form>
</div>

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