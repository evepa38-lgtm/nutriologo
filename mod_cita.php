<?php
include("db.php");

$mensaje = "";

if (isset($_GET['id']))      $id = $_GET['id'];
elseif (isset($_POST['id'])) $id = $_POST['id'];
else                          $id = '';

if (isset($_POST['guardar'])) {
    $id_cliente = $_POST['id_cliente'];
    $id_plan    = $_POST['id_plan'];
    $motivo     = $_POST['motivo'];
    $fecha      = $_POST['fecha'];
    $hora       = $_POST['hora'];
    $duracion   = $_POST['duracion'];

    $sql = "UPDATE bdcitas SET
        id_cliente='$id_cliente',
        id_plan='$id_plan',
        motivo='$motivo',
        fecha='$fecha',
        hora='$hora',
        duracion='$duracion'
        WHERE id_cita='$id'";

    if (mysqli_query($conexion, $sql)) {
        $mensaje = "Cita actualizada correctamente";
    } else {
        $mensaje = "Error: ".mysqli_error($conexion);
    }
}

$f = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT * FROM bdcitas WHERE id_cita = '$id'"));

$clientes = mysqli_query($conexion, "SELECT id_cliente, nombre FROM dbclientes ORDER BY nombre");
$planes   = mysqli_query($conexion, "SELECT * FROM bdplanes ORDER BY precio ASC");

$horarios = ['10:00','11:00','12:00','13:00','15:00','16:00','17:00','18:00'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Modificar Cita</title>
    <link rel="stylesheet" href="eu.css"></head>
<body>
<img src="ima/logo.png" class="logo-esquina">

<?php if ($mensaje): ?>
<div id="toast" class="toast">✓ <?php echo $mensaje; ?></div>
<?php endif; ?>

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

<form class="form-cita-mod" method="POST">
    <h1 class="titulo-cita">MODIFICAR CITA</h1>

    <?php if ($f): ?>

    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <div class="grupo-campo">
        <label class="titulo-campo">Cliente</label>
        <select name="id_cliente" required>
            <?php while($c = mysqli_fetch_assoc($clientes)) { ?>
                <option value="<?php echo $c['id_cliente']; ?>"
                    <?php if($c['id_cliente'] == $f['id_cliente']) echo 'selected'; ?>>
                    [<?php echo $c['id_cliente']; ?>] <?php echo $c['nombre']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="grupo-campo">
        <label class="titulo-campo">Motivo</label>
        <input type="text" name="motivo" value="<?php echo $f['motivo']; ?>" required>
    </div>

    <div class="grupo-campo">
        <label class="titulo-campo">Plan</label>
        <select name="id_plan" required>
            <?php while($p = mysqli_fetch_assoc($planes)) { ?>
                <option value="<?php echo $p['id_plan']; ?>"
                    <?php if($p['id_plan'] == $f['id_plan']) echo 'selected'; ?>>
                    <?php echo $p['descripcion']." ($".number_format($p['precio'],2).")"; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="fila-doble">
        <div class="grupo-campo estilo-auto-015">
            <label class="titulo-campo">Fecha</label>
            <input type="date" name="fecha" value="<?php echo $f['fecha']; ?>" required>
        </div>
        <div class="grupo-campo estilo-auto-015">
            <label class="titulo-campo">Hora</label>
            <select name="hora" required>
                <?php foreach($horarios as $h) { ?>
                    <option value="<?php echo $h; ?>"
                        <?php if($h.':00' == $f['hora']) echo 'selected'; ?>>
                        <?php echo date("g:i A", strtotime($h)); ?>
                    </option>
                <?php } ?>
            </select>
        </div>
    </div>

    <div class="grupo-campo">
        <label class="titulo-campo">Duración</label>
        <select name="duracion">
            <option value="30"  <?php if($f['duracion']==30) echo 'selected'; ?>>30 minutos</option>
            <option value="45"  <?php if($f['duracion']==45) echo 'selected'; ?>>45 minutos</option>
            <option value="60"  <?php if($f['duracion']==60) echo 'selected'; ?>>1 hora</option>
            <option value="90"  <?php if($f['duracion']==90) echo 'selected'; ?>>1 hora 30 min</option>
        </select>
    </div>

    <div class="botones-form">
        <a href="b_citas.php" class="btn-form-volver">← Volver</a>
        <button type="submit" name="guardar" class="btn-form-actualizar">Actualizar</button>
    </div>

    <?php else: ?>
        <p class="estilo-auto-016">Cita no encontrada.</p>
        <div class="botones-form">
            <a href="b_citas.php" class="btn-form-volver">← Volver</a>
        </div>
    <?php endif; ?>

</form>

<script>
function toggleMenu() {
    var menu = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}
setTimeout(() => {
    let toast = document.getElementById("toast");
    if (toast) { toast.style.opacity = "0"; setTimeout(() => toast.remove(), 500); }
}, 4000);
</script>

</body>
</html>
