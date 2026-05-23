<?php
include("db.php");

$id      = $_GET['id'] ?? $_POST['id_cliente'] ?? '';
$mensaje = "";

if ($_POST && isset($_POST['guardar'])) {
    $id_dg = $_POST['id_dg'];
    $sql = "UPDATE bddis_gustos SET
        gustos='{$_POST['gustos']}',
        disgustos='{$_POST['disgustos']}',
        solicitudes='{$_POST['solicitudes']}'
        WHERE id_dis_gustos='$id_dg'";
    if (mysqli_query($conexion, $sql)) $mensaje = "Registro actualizado correctamente";
}

$f       = mysqli_fetch_assoc(mysqli_query($conexion,
    "SELECT * FROM bddis_gustos WHERE id_cliente='$id' ORDER BY id_dis_gustos DESC LIMIT 1"));
$cliente = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente='$id'"));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Modificar Gustos y Disgustos</title>
    <link rel="stylesheet" href="eu.css"></head>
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
        <div class="submenu-botones">
        <a href="b_gus.php" class="btn-opcion cerrar">Volver</a>
        <a href="b_gus.php" class="btn-opcion">Buscar</a>
        <a href="inicio.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
    </div>
</div>

<div class="pagina">
    <div class="encabezado">
        <h1>GUSTOS Y DISGUSTOS</h1>
        <p>Modificar preferencias alimentarias</p>
    </div>

    <div class="cliente-badge">
        👤 <?php echo $cliente['nombre']; ?> &nbsp;|&nbsp; ID: <?php echo $id; ?>
    </div>

    <?php if (!$f): ?>
        <p class="sin-datos">Este cliente no tiene registros.
            <a href="a_gus.php?id=<?php echo $id; ?>" class="btn-volver margen-izq">Agregar uno</a>
        </p>
    <?php else: ?>
    <form method="POST" class="estilo-auto-019">
        <input type="hidden" name="id_cliente" value="<?php echo $id; ?>">
        <input type="hidden" name="id_dg"      value="<?php echo $f['id_dis_gustos']; ?>">
        <input type="hidden" name="guardar"    value="1">

        <div class="tarjetas">
            <div class="tarjeta">
                <h2>Gustos alimentarios</h2>
                <p class="desc">Escribe aquí los alimentos que más disfrutas.</p>
                <textarea name="gustos"><?php echo htmlspecialchars($f['gustos']); ?></textarea>
            </div>
            <div class="tarjeta">
                <h2>Disgustos</h2>
                <p class="desc">Escribe aquí los alimentos que evitas por sabor, textura o intolerancia.</p>
                <textarea name="disgustos"><?php echo htmlspecialchars($f['disgustos']); ?></textarea>
            </div>
            <div class="tarjeta">
                <h2>Solicitudes</h2>
                <p class="desc">Menciona aquí restricciones religiosas, o si deseas incluir un alimento específico en tu dieta.</p>
                <textarea name="solicitudes"><?php echo htmlspecialchars($f['solicitudes']); ?></textarea>
            </div>
        </div>

        <div class="pie">
            <a href="b_gus.php" class="btn-volver">← Volver</a>
            <button type="submit" class="btn-guardar">Actualizar</button>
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