<?php
include("db.php");
 
$id = $_GET['id'] ?? $_POST['id_cliente'] ?? '';
 
if ($_POST && isset($_POST['guardar'])) {
    $id_dg  = 'DG' . rand(1000, 9999);
    $gustos = $_POST['gustos'];
    $dis    = $_POST['disgustos'];
    $sol    = $_POST['solicitudes'];
    mysqli_query($conexion, "INSERT INTO bddis_gustos VALUES ('$id_dg','$id','$gustos','$dis','$sol')");
    echo "<script>alert('Guardado correctamente'); window.location='b_gus.php';</script>";
    exit();
}
 
$cliente = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente='$id'"));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Gustos y Disgustos</title>
    <link rel="stylesheet" href="eu.css"></head>
<body>
<img src="ima/logo.png" class="logo-esquina">
 
<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="b_gus.php"                 class="btn-opcion cerrar">Volver</a>
        <a href="b_gus.php"    class="btn-opcion">Buscar</a>
        <a href="inicio.php"               class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>
 
<div class="pagina">
    <div class="encabezado">
        <h1>GUSTOS Y DISGUSTOS</h1>
        <p>Preferencias alimentarias del paciente</p>
    </div>
 
    <div class="cliente-badge">
        👤 <?php echo $cliente['nombre']; ?> &nbsp;|&nbsp; ID: <?php echo $id; ?>
    </div>
 
    <form method="POST" class="estilo-auto-005">
        <input type="hidden" name="id_cliente" value="<?php echo $id; ?>">
        <input type="hidden" name="guardar"    value="1">
 
        <div class="tarjetas">
            <div class="tarjeta">
                <h2>Gustos alimentarios</h2>
                <p class="desc">Escribe aquí los alimentos que más disfrutas.</p>
                <textarea name="gustos" placeholder="Campo para escribir"></textarea>
            </div>
            <div class="tarjeta">
                <h2>Disgustos</h2>
                <p class="desc">Escribe aquí los alimentos que evitas por sabor, textura o intolerancia.</p>
                <textarea name="disgustos" placeholder="Campo para escribir"></textarea>
            </div>
            <div class="tarjeta">
                <h2>Solicitudes</h2>
                <p class="desc">Menciona aquí restricciones religiosas, o si deseas incluir un alimento específico en tu dieta.</p>
                <textarea name="solicitudes" placeholder="Campo para escribir"></textarea>
            </div>
        </div>
 
        <div class="pie">
            <a href="b_gus.php" class="btn-volver">← Volver</a>
            <button type="submit" class="btn-guardar">Guardar</button>
        </div>
    </form>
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