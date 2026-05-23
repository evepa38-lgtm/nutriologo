<?php
include("db.php");
$sql = "SELECT * FROM dbclientes";
$resultado = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultas</title>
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
<div class="contenedor-consultas">
    <div class="buscador">
        <input type="text" id="busqueda" placeholder="Buscar cliente...">
        <span class="icono">🔍</span>
    </div>
    <div class="grid-clientes">
<?php while($fila = mysqli_fetch_assoc($resultado)) { ?>
    <a href="ver_cliente.php?id=<?php echo $fila['id_cliente']; ?>" 
   class="card-cliente" 
   data-nombre="<?php echo strtolower($fila['nombre']); ?>"
   data-id="<?php echo $fila['id_cliente']; ?>">
    <div class="icono-user">👤</div>
    <p><?php echo $fila['nombre']; ?></p>
</a>
<?php } ?>
</div> 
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
<script>
document.getElementById("busqueda").addEventListener("keyup", function() {
    let filtro = this.value.toLowerCase();
    let tarjetas = document.querySelectorAll(".card-cliente");

    tarjetas.forEach(function(tarjeta) {
        let nombre = tarjeta.getAttribute("data-nombre");
        let id = tarjeta.getAttribute("data-id");

        if (nombre.includes(filtro) || id.includes(filtro)) {
            tarjeta.style.display = "";
        } else {
            tarjeta.style.display = "none";
        }
    });
});
</script>
</body>
</html>