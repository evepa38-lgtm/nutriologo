
<!DOCTYPE html>
<html lang="es">
<head>
<link href="eu.css" rel="stylesheet" type="text/css">
        <meta charset="utf-8">
<title>Modificar Pacientes</title>
</head>
</head>

<body>
<img src="ima/logo.png" class="logo-esquina">
<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="home.php" class="btn-opcion cerrar">Inicio</a>
        <a href="altas.php" class="btn-opcion">Altas</a>
        <a href="bajas.php" class="btn-opcion">Bajas</a>
        <a href="modificaciones.php" class="btn-opcion">Modificaciones</a>
        <a href="consultas.php" class="btn-opcion">Consultas</a>
        <a href="inicio.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>
<div class="contenedor">
    <h2>Gestión de Modificación de Pacientes</h2>
        <?php
    include("db.php"); // si guardas ahí tu conexión

    $sql = "SELECT * FROM dbclientes";
    $resultado = mysqli_query($conexion, $sql);
    ?>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Acción</th>
    </tr>

    <?php while($fila = mysqli_fetch_assoc($resultado)) { ?>
    <tr>
        <td><?php echo $fila['id_cliente']; ?></td>
        <td><?php echo $fila['nombre']; ?></td>
        <td><?php echo $fila['correo']; ?></td>
        <td>
            <a href="modificar.php?id=<?php echo $fila['id_cliente']; ?>"class="btn-editar">
                Modificar
            </a>
        </td>
    </tr>
    <?php } ?>
</table>
</div>
<script>
function toggleMenu() {
    var menu = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    if (menu.classList.contains("activo")) {
        boton.style.display = "none";
    } else {
        boton.style.display = "block";
    }
}
</script>
</body>
</html>