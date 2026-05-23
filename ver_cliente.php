<?php
include("db.php");
$id = $_GET['id'];
$sql = "SELECT * FROM dbclientes WHERE id_cliente = '$id'";
$resultado = mysqli_query($conexion, $sql);
$fila = mysqli_fetch_assoc($resultado);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cliente</title>
    <link rel="stylesheet" href="eu.css">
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
<div class="contenido-altas">
    <form class="form-ficha">
        <h1 class="titulo-form">CLIENTE</h1>
        <div class="fila">
            <label>ID</label>
            <input type="text" value="<?php echo $fila['id_cliente']; ?>" disabled>
        </div>
        <div class="fila">
            <label>Nombre</label>
            <input type="text" value="<?php echo $fila['nombre']; ?>" disabled>
        </div>
        <div class="fila">
            <label>Fecha</label>
            <input type="text" value="<?php echo $fila['fecha_nacimiento']; ?>" disabled>
        </div>
        <div class="fila">
            <label>Celular</label>
            <input type="text" value="<?php echo $fila['celular']; ?>" disabled>
        </div>
        <div class="fila">
            <label>Correo</label>
            <input type="text" value="<?php echo $fila['correo']; ?>" disabled>
        </div>
        <div class="fila">
            <label>Edad</label>
            <input type="text" value="<?php echo $fila['edad']; ?>" disabled>
        </div>
        <div class="fila">
            <label>Sexo</label>
            <input type="text" value="<?php echo $fila['sexo']; ?>" disabled>
        </div>
        <div class="fila">
            <label>Nacionalidad</label>
            <input type="text" value="<?php echo $fila['nacionalidad']; ?>" disabled>
        </div>
        <div class="fila">
            <label>Ocupación</label>
            <input type="text" value="<?php echo $fila['ocupacion']; ?>" disabled>
        </div>
        <div class="fila">
            <label>Religión</label>
            <input type="text" value="<?php echo $fila['religion']; ?>" disabled>
        </div>
    </form>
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