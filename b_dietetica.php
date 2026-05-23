<?php
include("db.php");

/* ELIMINAR último registro del cliente */
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $ultimo = mysqli_fetch_assoc(mysqli_query($conexion,
        "SELECT id_ed FROM bdevaluacion_dietetica WHERE id_cliente='$id' ORDER BY id_ed DESC LIMIT 1"));
    if ($ultimo) {
        mysqli_query($conexion, "DELETE FROM bdevaluacion_dietetica WHERE id_ed='{$ultimo['id_ed']}'");
    }
    header("Location: b_dietetica.php");
    exit();
}

$clientes = mysqli_query($conexion, "SELECT id_cliente, nombre FROM dbclientes ORDER BY id_cliente ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Evaluación Dietética - Clientes</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>
<img src="ima/logo.png" class="logo-esquina">

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="evaluaciones.php" class="btn-opcion cerrar">Volver</a>
        <a href="b_dietetica.php" class="btn-opcion">Buscar</a>
        <a href="inicio.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenedor">
    <h2>Evaluación Dietética - Clientes</h2>

    <div class="barra-busqueda">
        <input type="text" id="buscador" placeholder="🔍  Buscar por nombre o ID..." onkeyup="filtrarTabla()">
    </div>

    <table id="tablaClientes">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while($c = mysqli_fetch_assoc($clientes)): ?>
            <tr>
                <td><?php echo $c['id_cliente']; ?></td>
                <td><?php echo $c['nombre']; ?></td>
                <td>
                    <div class="acciones">
                        <a href="a_ed.php?id=<?php echo $c['id_cliente']; ?>" class="btn-agregar">Agregar</a>
                        <a href="ver_ed.php?id=<?php echo $c['id_cliente']; ?>"    class="btn-ver">Ver</a>
                        <a href="mod_ed.php?id=<?php echo $c['id_cliente']; ?>" class="btn-modificar">Modificar</a>
                        <button class="btn-eliminar" onclick="confirmarEliminar(<?php echo $c['id_cliente']; ?>, '<?php echo htmlspecialchars($c['nombre']); ?>')">Eliminar</button>
                    </div>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <p class="sin-resultados" id="sinResultados">No se encontraron clientes.</p>
</div>

<div id="modalEliminar" class="modal-overlay">
    <div class="modal-box">
        <p>¿Eliminar el último registro dietético de <strong id="nombreEliminar"></strong>?</p>
        <div class="modal-acciones">
            <a id="linkEliminar" href="#" class="btn-eliminar estilo-auto-008">Sí, eliminar</a>
            <button class="btn-modificar estilo-auto-008" onclick="cerrarModal()">Cancelar</button>
        </div>
    </div>
</div>

<script>
function toggleMenu() {
    var menu = document.getElementById("sidebar"), boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}
function filtrarTabla() {
    var texto = document.getElementById("buscador").value.toLowerCase();
    var filas = document.querySelectorAll("#tablaClientes tbody tr");
    var n = 0;
    filas.forEach(f => {
        var coincide = f.cells[0].textContent.toLowerCase().includes(texto) || f.cells[1].textContent.toLowerCase().includes(texto);
        f.style.display = coincide ? "" : "none";
        if (coincide) n++;
    });
    document.getElementById("sinResultados").style.display = n === 0 ? "block" : "none";
}
function confirmarEliminar(id, nombre) {
    document.getElementById("nombreEliminar").textContent = nombre;
    document.getElementById("linkEliminar").href = "b_dietetica.php?eliminar=" + id;
    document.getElementById("modalEliminar").style.display = "flex";
}
function cerrarModal() {
    document.getElementById("modalEliminar").style.display = "none";
}
</script>
</body>
</html>