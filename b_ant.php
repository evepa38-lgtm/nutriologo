<?php
include("db.php");

/* ELIMINAR */
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];

    $r = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT id_malestares FROM bdantecedentes WHERE id_cliente='$id'"));
    $id_malestares = $r['id_malestares'] ?? '';

    if ($id_malestares) {
        mysqli_query($conexion, "DELETE FROM bdcatalogo_malestares WHERE id_malestares='$id_malestares'");
    }
    mysqli_query($conexion, "DELETE FROM bdantecedentes WHERE id_cliente = '$id'");

    header("Location: b_ant.php?ok=eliminado");
    exit();
}

$resultado = mysqli_query($conexion, "SELECT * FROM dbclientes ORDER BY id_cliente ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Antecedentes</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>
<img src="ima/logo.png" class="logo-esquina">
<?php if(isset($_GET['ok'])): ?>
<div id="toast" class="toast">
    <?php
    if($_GET['ok'] == "1")             echo "✔ Antecedentes guardados correctamente";
    elseif($_GET['ok'] == "eliminado") echo "🗑 Antecedentes eliminados correctamente";
    ?>
</div>
<script>
setTimeout(() => {
    let t = document.getElementById("toast");
    if(t) t.remove();
}, 3000);
</script>
<?php endif; ?>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="antecedentes.php" class="btn-opcion cerrar">Volver</a>
        <a href="b_ant.php" class="btn-opcion">Buscar</a>
        <a href="inicio.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenedor">
    <h2>Antecedentes</h2>

    <div class="barra-busqueda">
        <input type="text" id="buscador" placeholder="Buscar por nombre o ID..." onkeyup="filtrarTabla()">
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
            <?php while($fila = mysqli_fetch_assoc($resultado)) { ?>
            <tr>
                <td><?php echo $fila['id_cliente']; ?></td>
                <td><?php echo $fila['nombre']; ?></td>
                <td>
                    <div class="acciones">
                        <a href="a_ant.php?id=<?php echo $fila['id_cliente']; ?>" class="btn-agregar">Agregar</a>
                        <a href="ver_ant.php?id=<?php echo $fila['id_cliente']; ?>"  class="btn-ver">Ver</a>
                        <a href="mod_ant.php?id=<?php echo $fila['id_cliente']; ?>"  class="btn-modificar">Modificar</a>
                        <button class="btn-eliminar" onclick="confirmarEliminar('<?php echo $fila['id_cliente']; ?>','<?php echo htmlspecialchars($fila['nombre']); ?>')">Eliminar</button>
                    </div>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <p class="sin-resultados" id="sinResultados">No se encontraron clientes con esa búsqueda.</p>
</div>

<!-- MODAL -->
<div id="modalEliminar" class="modal-overlay">
    <div class="modal-box">
        <p>¿Eliminar los antecedentes de <strong id="nombreEliminar"></strong>?</p>
        <div class="modal-acciones">
            <a id="linkEliminar" href="#" class="btn-eliminar">Sí, eliminar</a>
            <button class="btn-modificar" onclick="cerrarModal()">Cancelar</button>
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

function confirmarEliminar(id, nombre) {
    document.getElementById("nombreEliminar").textContent = nombre;
    document.getElementById("linkEliminar").href = "b_ant.php?eliminar=" + id;
    document.getElementById("modalEliminar").style.display = "flex";
}

function cerrarModal() {
    document.getElementById("modalEliminar").style.display = "none";
}
</script>
</body>
</html>