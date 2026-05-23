<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ubicación y Contacto</title>
    <link rel="stylesheet" href="eu.css"></head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="home.php"      class="btn-opcion cerrar">Inicio</a>
        <a href="altas.php"  class="btn-opcion">Tu perfil</a>
        <a href="alta_cita.php"     class="btn-opcion">Solicita tu cita</a>
        <a href="servicios.php" class="btn-opcion">Servicios</a>
        <a href="ubicacion.php" class="btn-opcion">Ubicación</a>
    </div>
</div>

<div class="contenedor-ubicacion">

    <a href="home.php" class="btn-volver-arriba">← Volver al inicio</a>

    <h1 class="titulo-pagina">📍 Encuéntranos</h1>
    <p class="subtitulo">Eduardo Román · Nutrición, salud y entrenamiento</p>

    <div class="grid-principal">

        <div class="caja-mapa">
            <div class="caja-mapa-header">🗺️ Nuestra ubicación</div>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3776.4234567890123!2d-99.5400!3d18.3450!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTjCsDIwJzQyLjAiTiA5OcKwMzInMjQuMCJX!5e0!3m2!1ses!2smx!4v1700000000000"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

        <div class="caja-info">
            <h3>📌 Información de contacto</h3>

            <div class="item-info">
                <span class="icono">🏠</span>
                <span class="texto">
                    <strong>Dirección</strong>
                    Av. Insurgentes #123, Col. Centro<br>
                    Iguala de la Independencia, Guerrero<br>
                    C.P. 40000
                </span>
            </div>

            <div class="item-info">
                <span class="icono">📞</span>
                <span class="texto">
                    <strong>Teléfono</strong>
                    <a href="tel:7331234567">733 123 4567</a>
                </span>
            </div>

            <div class="item-info">
                <span class="icono">✉️</span>
                <span class="texto">
                    <strong>Correo</strong>
                    <a href="mailto:contacto@eduardoroman.com">contacto@eduardoroman.com</a>
                </span>
            </div>

            <div class="item-info">
                <span class="icono">🚗</span>
                <span class="texto">
                    <strong>Cómo llegar</strong>
                    A 2 cuadras del Zócalo, frente al mercado municipal. Estacionamiento gratuito.
                </span>
            </div>

            <div class="acciones-rapidas">
                <a href="https://wa.me/527331234567" target="_blank" class="btn-accion wapp">💬 WhatsApp</a>
                <a href="tel:7331234567" class="btn-accion tel">📞 Llamar</a>
                <a href="https://maps.google.com/?q=Iguala+de+la+Independencia,+Guerrero" target="_blank" class="btn-accion">🧭 Cómo llegar</a>
            </div>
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
</script>

</body>
</html>
