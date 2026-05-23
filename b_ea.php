<?php
include("db.php");

/* ELIMINAR EVALUACIONES de un cliente (todas las que tenga) */
if (isset($_GET['eliminar'])) {
    $id_cliente = $_GET['eliminar'];
    /* Borra evaluaciones ligadas a los historiales de ese cliente */
    $sql = "DELETE e FROM bdevaluaciones e
            INNER JOIN bdhistorial_clinico h ON e.id_historial = h.id_historial
            WHERE h.id_cliente = '$id_cliente'";
    mysqli_query($conexion, $sql);
    header("Location: b_ea.php");
    exit();
}

/* CONSULTA: traemos los clientes */
$sql = "SELECT id_cliente, nombre FROM dbclientes ORDER BY id_cliente ASC";
$resultado = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Evaluaciones Antropométricas</title>
    <link rel="stylesheet" href="eu.css"></head>
<body>
<img src="ima/logo.png" class="logo-esquina">
<!-- MENÚ -->
<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="evaluaciones.php" class="btn-opcion cerrar">Volver</a>
        <a href="b_ea.php"         class="btn-opcion">Buscar</a>
        <a href="inicio.php"       class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenedor">
    <h2>Evaluaciones Antropométricas</h2>

    <!-- BUSCADOR -->
    <div class="barra-busqueda">
        <input type="text" id="buscador" placeholder="🔍  Buscar por ID o nombre..." onkeyup="filtrarTabla()">
    </div>

    <!-- TABLA DE CLIENTES -->
    <table id="tablaEval">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($f = mysqli_fetch_assoc($resultado)) { ?>
            <tr>
                <td><?php echo $f['id_cliente']; ?></td>
                <td><?php echo $f['nombre']; ?></td>
                <td>
                    <div class="acciones">
                        <a href="a_ea.php?id_cliente=<?php echo $f['id_cliente']; ?>" class="btn-alta">Agregar</a>
                        <a href="ver_ea.php?id_cliente=<?php echo $f['id_cliente']; ?>"   class="btn-ver">Ver</a>
                        <a href="mod_ea.php?id_cliente=<?php echo $f['id_cliente']; ?>"   class="btn-modificar">Modificar</a>
                        <button class="btn-eliminar" onclick="confirmarEliminar('<?php echo $f['id_cliente']; ?>', '<?php echo htmlspecialchars($f['nombre']); ?>')">Eliminar</button>
                    </div>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <p class="sin-resultados" id="sinResultados">No se encontraron resultados con esa búsqueda.</p>
</div>

<!-- MODAL CONFIRMACIÓN -->
<div id="modalEliminar" class="modal-overlay">
    <div class="modal-box">
        <p>¿Seguro que quieres eliminar las evaluaciones de <strong id="nombreEliminar"></strong>?</p>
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
    var filas = document.querySelectorAll("#tablaEval tbody tr");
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

function confirmarEliminar(idCliente, nombre) {
    document.getElementById("nombreEliminar").textContent = nombre;
    document.getElementById("linkEliminar").href = "b_ea.php?eliminar=" + idCliente;
    document.getElementById("modalEliminar").style.display = "flex";
}

function cerrarModal() {
    document.getElementById("modalEliminar").style.display = "none";
}
</script>

</body>
</html>