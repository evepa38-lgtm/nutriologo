<?php
include("db.php");

if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    mysqli_query($conexion, "DELETE FROM bdhistorial_citas WHERE id_cita = '$id'");
    mysqli_query($conexion, "DELETE FROM bdcitas WHERE id_cita = '$id'");
    header("Location: b_citas.php");
    exit();
}

$sql = "SELECT c.id_cita, c.fecha, c.hora, c.motivo, c.id_cliente, cl.nombre
        FROM bdcitas c
        LEFT JOIN dbclientes cl ON c.id_cliente = cl.id_cliente
        ORDER BY c.fecha DESC, c.hora DESC";
$resultado = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Gestión de Citas</title>
    <link rel="stylesheet" href="eu.css"></head>
<body>
<img src="ima/logo.png" class="logo-esquina">

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="citas.php"      class="btn-opcion cerrar">Volver</a>
        <a href="alta_cita.php"  class="btn-opcion">Nueva cita</a>
        <a href="home.php"       class="btn-opcion cerrar">Inicio</a>
        <a href="inicio.php"     class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenedor">
    <h2>Gestión de Citas</h2>

    <a href="alta_cita.php" class="btn-nueva">+ Nueva cita</a>

    <div class="barra-busqueda">
        <input type="text" id="buscador" placeholder="🔍  Buscar por cliente, fecha o motivo..." onkeyup="filtrarTabla()">
    </div>

    <table id="tablaCitas">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Motivo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($resultado) > 0): ?>
                <?php while($f = mysqli_fetch_assoc($resultado)) { ?>
                <tr>
                    <td><?php echo $f['nombre']; ?></td>
                    <td><?php echo $f['fecha']; ?></td>
                    <td><?php echo date("g:i A", strtotime($f['hora'])); ?></td>
                    <td><?php echo $f['motivo']; ?></td>
                    <td>
                        <div class="acciones">
                            <a href="ver_cita.php?id=<?php echo $f['id_cita']; ?>" class="btn-ver">Ver</a>
                            <a href="mod_cita.php?id=<?php echo $f['id_cita']; ?>" class="btn-modificar">Modificar</a>
                            <button class="btn-eliminar" onclick="confirmarEliminar('<?php echo $f['id_cita']; ?>', '<?php echo htmlspecialchars($f['nombre']); ?>')">Eliminar</button>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            <?php else: ?>
                <tr><td colspan="5" class="estilo-auto-007">No hay citas registradas todavía.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <p class="sin-resultados" id="sinResultados">No se encontraron resultados.</p>
</div>

<div id="modalEliminar" class="modal-overlay">
    <div class="modal-box">
        <p>¿Seguro que quieres eliminar la cita de <strong id="nombreEliminar"></strong>?</p>
        <div class="modal-acciones">
            <a id="linkEliminar" href="#" class="btn-eliminar estilo-auto-006">Sí, eliminar</a>
            <button class="btn-modificar estilo-auto-006" onclick="cerrarModal()">Cancelar</button>
        </div>
    </div>
</div>

<script>
function toggleMenu() {
    var menu  = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}
function filtrarTabla() {
    var texto = document.getElementById("buscador").value.toLowerCase();
    var filas = document.querySelectorAll("#tablaCitas tbody tr");
    var encontrados = 0;
    filas.forEach(function(fila) {
        var contenido = fila.textContent.toLowerCase();
        if (contenido.includes(texto)) { fila.style.display = ""; encontrados++; }
        else fila.style.display = "none";
    });
    document.getElementById("sinResultados").style.display = encontrados === 0 ? "block" : "none";
}
function confirmarEliminar(id, nombre) {
    document.getElementById("nombreEliminar").textContent = nombre;
    document.getElementById("linkEliminar").href = "b_citas.php?eliminar=" + id;
    document.getElementById("modalEliminar").style.display = "flex";
}
function cerrarModal() { document.getElementById("modalEliminar").style.display = "none"; }
</script>

</body>
</html>
