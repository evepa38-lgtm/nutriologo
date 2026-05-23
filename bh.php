<?php
include("db.php");

/* ELIMINAR HISTORIAL */
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM bdhistorial_clinico WHERE id_cliente = '$id'";
    mysqli_query($conexion, $sql);
    header("Location: bh.php");
    exit();
}

/* CONSULTA */
$sql = "SELECT * FROM dbclientes ORDER BY id_cliente ASC";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Clientes</title>
    <link rel="stylesheet" href="eu.css">
</head>

<body>
<img src="ima/logo.png" class="logo-esquina">

<!-- MENÚ -->
<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="historial_clinico.php" class="btn-opcion cerrar">Volver</a>
        <a href="bh.php" class="btn-opcion">Buscar</a>
        <a href="inicio.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenedor">
    <h2>Gestión de Clientes</h2>

    <!-- BARRA DE BÚSQUEDA -->
    <div class="barra-busqueda">
        <input type="text" id="buscador" placeholder="🔍  Buscar por nombre o ID..." onkeyup="filtrarTabla()">
    </div>

    <!-- TABLA -->
    <table id="tablaClientes">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($fila = mysqli_fetch_assoc($resultado)) { ?>
            <tr>
                <td><?php echo $fila['id_cliente']; ?></td>
                <td><?php echo $fila['nombre']; ?></td>
                <td>
                    <div class="acciones">
                        <a href="a_historial_clinico.php?id=<?php echo $fila['id_cliente']; ?>" class="btn-agregar">Agregar</a>
                        <a href="ver_hc.php?id=<?php echo $fila['id_cliente']; ?>" class="btn-ver">Ver</a>
                        <a href="mod_hc.php?id=<?php echo $fila['id_cliente']; ?>"  class="btn-modificar">Modificar</a>
                        <button class="btn-eliminar" onclick="confirmarEliminar(<?php echo $fila['id_cliente']; ?>, '<?php echo htmlspecialchars($fila['nombre']); ?>')">Eliminar</button>
                    </div>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <p class="sin-resultados" id="sinResultados">No se encontraron clientes con esa búsqueda.</p>
</div>

<!-- MODAL CONFIRMACIÓN -->
<div id="modalEliminar" class="modal-overlay">
    <div class="modal-box">
        <p>¿Eliminar el historial clínico de <strong id="nombreEliminar"></strong>?</p>
        <div class="modal-acciones">
            <a id="linkEliminar" href="#" class="btn-eliminar estilo-auto-006">Sí, eliminar</a>
            <button class="btn-modificar estilo-auto-006" onclick="cerrarModal()">Cancelar</button>
        </div>
    </div>
</div>

<script>
/* Menú lateral */
function toggleMenu() {
    var menu  = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}

/* Búsqueda en tiempo real por nombre e ID */
function filtrarTabla() {
    var texto = document.getElementById("buscador").value.toLowerCase();
    var filas = document.querySelectorAll("#tablaClientes tbody tr");
    var encontrados = 0;

    filas.forEach(function(fila) {
        var id     = fila.cells[0].textContent.toLowerCase();
        var nombre = fila.cells[1].textContent.toLowerCase();
        if (id.includes(texto) || nombre.includes(texto)) {
            fila.style.display = "";
            encontrados++;
        } else {
            fila.style.display = "none";
        }
    });

    document.getElementById("sinResultados").style.display = encontrados === 0 ? "block" : "none";
}

/* Modal de confirmación de eliminación */
function confirmarEliminar(id, nombre) {
    document.getElementById("nombreEliminar").textContent = nombre;
    document.getElementById("linkEliminar").href = "bh.php?eliminar=" + id;
    document.getElementById("modalEliminar").style.display = "flex";
}

function cerrarModal() {
    document.getElementById("modalEliminar").style.display = "none";
}
</script>

</body>
</html>