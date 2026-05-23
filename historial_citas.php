<?php
include("db.php");

if (isset($_GET['completar'])) {
    $id = $_GET['completar'];
    mysqli_query($conexion, "UPDATE bdhistorial_citas SET completada=1, proximo=0, cancelada=0 WHERE id_cita='$id'");
    header("Location: historial_citas.php");
    exit();
}
if (isset($_GET['cancelar'])) {
    $id = $_GET['cancelar'];
    mysqli_query($conexion, "UPDATE bdhistorial_citas SET cancelada=1, proximo=0, completada=0 WHERE id_cita='$id'");
    header("Location: historial_citas.php");
    exit();
}

$sql = "SELECT c.id_cita, c.fecha, c.hora, c.motivo, cl.nombre,
               h.pendiente, h.proximo, h.cancelada, h.completada
        FROM bdcitas c
        LEFT JOIN dbclientes cl ON c.id_cliente = cl.id_cliente
        LEFT JOIN bdhistorial_citas h ON c.id_cita = h.id_cita
        ORDER BY c.fecha DESC, c.hora DESC";
$resultado = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Historial de Citas</title>
    <link rel="stylesheet" href="eu.css"></head>
<body>
<img src="ima/logo.png" class="logo-esquina">

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="citas.php"   class="btn-opcion cerrar">Volver</a>
        <a href="b_citas.php" class="btn-opcion">Gestionar citas</a>
        <a href="home.php"    class="btn-opcion cerrar">Inicio</a>
        <a href="inicio.php"  class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenedor">
    <h2>📜 Historial de Citas</h2>

    <table>
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Motivo</th>
                <th>Estado</th>
                <th>Cambiar estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($resultado) > 0): ?>
                <?php while($f = mysqli_fetch_assoc($resultado)) {
                    $estado_txt = "Próxima"; $estado_class = "estado-proximo";
                    if ($f['pendiente'])  { $estado_txt = "⏳ En espera"; $estado_class = "estado-pendiente"; }
                    else if ($f['cancelada'])  { $estado_txt = "Cancelada";  $estado_class = "estado-cancelada"; }
                    else if ($f['completada']) { $estado_txt = "Completada"; $estado_class = "estado-completada"; }
                ?>
                <tr>
                    <td><?php echo $f['nombre']; ?></td>
                    <td><?php echo $f['fecha']; ?></td>
                    <td><?php echo date("g:i A", strtotime($f['hora'])); ?></td>
                    <td><?php echo $f['motivo']; ?></td>
                    <td><span class="estado <?php echo $estado_class; ?>"><?php echo $estado_txt; ?></span></td>
                    <td class="acciones">
                        <?php if (!$f['completada']): ?>
                            <a href="historial_citas.php?completar=<?php echo $f['id_cita']; ?>" class="btn-completar">✓ Completar</a>
                        <?php endif; ?>
                        <?php if (!$f['cancelada']): ?>
                            <a href="historial_citas.php?cancelar=<?php echo $f['id_cita']; ?>" class="btn-cancelar">✗ Cancelar</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php } ?>
            <?php else: ?>
                <tr><td colspan="6" class="estilo-auto-007">No hay citas en el historial.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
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
