<?php
include("db.php");

$id = $_GET['id'] ?? $_POST['id_cliente'] ?? '';
$mensaje = "";

if ($_POST && isset($_POST['guardar'])) {
    $id_ed = $_POST['id_ed'];
    $sql = "UPDATE bdevaluacion_dietetica SET
        desayuno='{$_POST['desayuno']}', almuerzo='{$_POST['almuerzo']}',
        colacion='{$_POST['colacion']}', comida='{$_POST['comida']}',
        colacion2='{$_POST['colacion2']}', cena='{$_POST['cena']}',
        extras='{$_POST['extras']}'
        WHERE id_ed='$id_ed'";
    if (mysqli_query($conexion, $sql)) $mensaje = "Registro actualizado correctamente";
}

/* Cargar el más reciente */
$f = mysqli_fetch_assoc(mysqli_query($conexion,
    "SELECT * FROM bdevaluacion_dietetica WHERE id_cliente='$id' ORDER BY id_ed DESC LIMIT 1"));
$cliente = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente='$id'"));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Modificar Evaluación Dietética</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>
<img src="ima/logo.png" class="logo-esquina">

<?php if ($mensaje): ?>
<div id="toast" class="toast"><?php echo $mensaje; ?></div>
<?php endif; ?>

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
    <?php if (!$f): ?>
        <div class="form-ficha">
            <h1 class="titulo-form">MODIFICAR EVALUACIÓN DIETÉTICA</h1>
            <p class="estilo-auto-017">
                Este cliente no tiene registros. 
                <a href="a_ed.php?id=<?php echo $id; ?>" class="btn-actualizar">Agregar uno</a>
            </p>
        </div>
    <?php else: ?>
    <form class="form-ficha" method="POST">
        <h1 class="titulo-form">MODIFICAR EVALUACIÓN DIETÉTICA</h1>
        <p class="estilo-auto-018">
            Editando registro más reciente: <strong><?php echo $f['id_ed']; ?></strong>
        </p>

        <input type="hidden" name="id_cliente" value="<?php echo $id; ?>">
        <input type="hidden" name="id_ed"      value="<?php echo $f['id_ed']; ?>">
        <input type="hidden" name="guardar"    value="1">

        <div class="fila">
            <label>Cliente</label>
            <input type="text" value="[<?php echo $id; ?>] <?php echo $cliente['nombre']; ?>" disabled>
        </div>
        <div class="fila"><label>Desayuno</label>   <input type="text" name="desayuno"  value="<?php echo $f['desayuno']; ?>"></div>
        <div class="fila"><label>Almuerzo</label>   <input type="text" name="almuerzo"  value="<?php echo $f['almuerzo']; ?>"></div>
        <div class="fila"><label>Colación 1</label> <input type="text" name="colacion"  value="<?php echo $f['colacion']; ?>"></div>
        <div class="fila"><label>Comida</label>     <input type="text" name="comida"    value="<?php echo $f['comida']; ?>"></div>
        <div class="fila"><label>Colación 2</label> <input type="text" name="colacion2" value="<?php echo $f['colacion2']; ?>"></div>
        <div class="fila"><label>Cena</label>       <input type="text" name="cena"      value="<?php echo $f['cena']; ?>"></div>
        <div class="fila"><label>Extras</label>     <input type="text" name="extras"    value="<?php echo $f['extras']; ?>"></div>

        <div class="fila-boton">
            <input type="submit" value="Actualizar">
            <a href="b_dietetica.php" class="btn-actualizar estilo-auto-004">← Volver</a>
        </div>
    </form>
    <?php endif; ?>
</div>

<script>
function toggleMenu() {
    var menu = document.getElementById("sidebar"), boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}
setTimeout(() => {
    let t = document.getElementById("toast");
    if (t) { t.style.opacity = "0"; setTimeout(() => t.remove(), 500); }
}, 4000);
</script>
</body>
</html>