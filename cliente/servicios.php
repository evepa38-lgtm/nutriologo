<?php
include("db.php");
$planes = mysqli_query($conexion, "SELECT * FROM bdplanes ORDER BY precio ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Servicios</title>
    <link rel="stylesheet" href="eu.css"></head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="home.php"      class="btn-opcion cerrar">Inicio</a>
        <a href="clientes.php"  class="btn-opcion">Tu perfil</a>
        <a href="citas.php"     class="btn-opcion">Solicita tu cita</a>
        <a href="ubicacion.php" class="btn-opcion">Ubicación</a>
        <a href="inicio.php"    class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenedor-servicios">

    <a href="home.php" class="btn-volver-arriba">← Volver al inicio</a>

    <h1 class="titulo-pagina">🌟 Nuestros Servicios</h1>
    <p class="subtitulo">Eduardo Román · Nutrición, salud y entrenamiento</p>

    <!-- ⭐ Servicios destacados -->
    <section class="seccion-servicios">
        <h2 class="seccion-titulo">⭐ Servicios destacados</h2>
        <div class="destacados-grid">
            <div class="destacado-card">
                <div class="emoji">🥗</div>
                <h4>Plan nutricional</h4>
                <p>Diseño personalizado de alimentación según tus objetivos</p>
            </div>
            <div class="destacado-card">
                <div class="emoji">📊</div>
                <h4>Evaluación antropométrica</h4>
                <p>Medición completa de composición corporal</p>
            </div>
            <div class="destacado-card">
                <div class="emoji">🏋️</div>
                <h4>Entrenamiento</h4>
                <p>Rutinas adaptadas para complementar tu plan</p>
            </div>
            <div class="destacado-card">
                <div class="emoji">💊</div>
                <h4>Suplementación</h4>
                <p>Recomendaciones profesionales según tus necesidades</p>
            </div>
        </div>
    </section>

    <!-- 📦 Paquetes Básicos -->
    <section class="seccion-servicios">
        <h2 class="seccion-titulo">📦 Paquetes Básicos</h2>

        <div class="paquetes-grid">
            <?php
            /* Filtrar planes con id que empiece con PB (Paquetes Básicos) */
            $basicos = mysqli_query($conexion, "SELECT * FROM bdplanes WHERE id_plan LIKE 'PB%' ORDER BY precio ASC");
            while ($p = mysqli_fetch_assoc($basicos)) { ?>
                <div class="paquete-card">
                    <div class="descripcion"><?php echo $p['descripcion']; ?></div>
                    <div class="precio">$<?php echo number_format($p['precio'], 2); ?></div>
                    <div class="precio-mxn">MXN</div>
                    <a href="alta_cita.php" class="btn-agendar">📅 Agendar cita</a>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- 🎁 Paquetes Promocionales -->
    <section class="seccion-servicios">
        <h2 class="seccion-titulo">🎁 Paquetes Promocionales</h2>

        <div class="paquetes-grid">
            <?php
            $promos = mysqli_query($conexion, "SELECT * FROM bdplanes WHERE id_plan LIKE 'PP%' ORDER BY precio ASC");
            while ($p = mysqli_fetch_assoc($promos)) { ?>
                <div class="paquete-card promo">
                    <span class="badge-promo">PROMO</span>
                    <div class="descripcion"><?php echo $p['descripcion']; ?></div>
                    <div class="precio">$<?php echo number_format($p['precio'], 2); ?></div>
                    <div class="precio-mxn">MXN</div>
                    <a href="alta_cita.php" class="btn-agendar">📅 Agendar cita</a>
                </div>
            <?php } ?>
        </div>
    </section>

    <div class="nota-precios">
        💡 Los precios pueden variar según necesidades específicas. Te invitamos a agendar una primera consulta para diseñar el plan ideal para ti.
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
