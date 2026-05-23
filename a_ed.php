<?php
include("db.php");

$id = $_GET['id'] ?? $_POST['id_cliente'] ?? '';

if ($_POST && isset($_POST['guardar'])) {
    $id_ed = 'ED' . rand(1000, 9999);
    $des = $_POST['desayuno'];
    $alm = $_POST['almuerzo'];
    $col = $_POST['colacion'];
    $com = $_POST['comida'];
    $co2 = $_POST['colacion2'];
    $cen = $_POST['cena'];
    $ext = $_POST['extras'];

    $sql = "INSERT INTO bdevaluacion_dietetica VALUES ('$id_ed','$id','$des','$alm','$col','$com','$co2','$cen','$ext')";
    mysqli_query($conexion, $sql);
    echo "<script>alert('Guardado correctamente'); window.location='a_ed.php';</script>";
    exit();
}

$cliente = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente='$id'"));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Agregar Evaluación Dietética</title>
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
    <form class="form-ficha" method="POST">
        <h1 class="titulo-form">AGREGAR EVALUACIÓN DIETÉTICA</h1>

        <input type="hidden" name="id_cliente" value="<?php echo $id; ?>">
        <input type="hidden" name="guardar"    value="1">

        <div class="fila">
            <label>Cliente</label>
            <input type="text" value="[<?php echo $id; ?>] <?php echo $cliente['nombre']; ?>" disabled>
        </div>
        <div class="fila"><label>Desayuno</label>   <input type="text" name="desayuno"  placeholder="Ej: avena, fruta, jugo"></div>
        <div class="fila"><label>Almuerzo</label>   <input type="text" name="almuerzo"  placeholder="Ej: fruta, yogur"></div>
        <div class="fila"><label>Colación 1</label> <input type="text" name="colacion"  placeholder="Ej: galletas, nueces"></div>
        <div class="fila"><label>Comida</label>     <input type="text" name="comida"    placeholder="Ej: arroz, pollo, verduras"></div>
        <div class="fila"><label>Colación 2</label> <input type="text" name="colacion2" placeholder="Ej: fruta, gelatina"></div>
        <div class="fila"><label>Cena</label>       <input type="text" name="cena"      placeholder="Ej: sopa, pan, leche"></div>
        <div class="fila"><label>Extras</label>     <input type="text" name="extras"    placeholder="Ej: refrescos, dulces"></div>

        <div class="fila-boton">
            <input type="submit" value="Guardar">
            <a href="b_dietetica.php" class="btn-actualizar estilo-auto-004">← Volver</a>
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