<!DOCTYPE html>
<html>
<head>
    <link href="eu.css" rel="stylesheet" type="text/css">
    <meta charset="utf-8">
    <title>Bienvenidos</title></head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="home.php"         class="btn-opcion cerrar">Inicio</a>
        <a href="altas.php"    class="btn-opcion">Regístrate</a>
        <a href="alta_cita.php"        class="btn-opcion">Solicita tu cita</a>
        <a href="servicios.php"    class="btn-opcion">Servicios</a>
        <a href="ubicacion.php"    class="btn-opcion">Ubicación</a>
    </div>
</div>

<div class="main-container">
    <img src="ima/logoh.png" class="imagen_logo"/><br>
    <h1>¡Bienvenido al Sistema!</h1>

    <div class="tarjetas-home">
        <div class="card" onclick="irPerfil()">
            👤 Tu perfil
        </div>
        <div class="card" onclick="irCitas()">
            📅 Solicita tu cita
        </div>
        <div class="card" onclick="irServicios()">
            🌟 Servicios
        </div>
        <div class="card" onclick="irUbicacion()">
            📍 Ubicación
        </div>
    </div>
</div>

<script>
function toggleMenu() {
    var menu = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}
function irPerfil()    { window.location.href = "perfil.php"; }
function irCitas()     { window.location.href = "alta_cita.php"; }
function irServicios() { window.location.href = "servicios.php"; }
function irUbicacion() { window.location.href = "ubicacion.php"; }
</script>
</body>
</html>
