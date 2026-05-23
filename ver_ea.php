<?php
include("db.php");

$id_cliente = isset($_GET['id_cliente']) ? $_GET['id_cliente'] : '';

/* Nombre del cliente */
$nombre_cliente = '';
if ($id_cliente != '') {
    $q = mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente = '$id_cliente'");
    $c = mysqli_fetch_assoc($q);
    if ($c) $nombre_cliente = $c['nombre'];
}

/* Última evaluación de ese cliente */
$sql = "SELECT e.*, c.descripcion AS condicion_desc
        FROM bdevaluaciones e
        INNER JOIN bdhistorial_clinico h ON e.id_historial = h.id_historial
        LEFT JOIN bdcatalogo_condicion c ON e.id_condicion = c.id_condicion
        WHERE h.id_cliente = '$id_cliente'
        ORDER BY e.id_evaluaciones DESC
        LIMIT 1";
$resultado = mysqli_query($conexion, $sql);
$f = mysqli_fetch_assoc($resultado);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ver Evaluación</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>
<img src="ima/logo.png" class="logo-esquina">
<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="b_ea.php" class="btn-opcion cerrar">Volver</a>
        <a href="home.php"           class="btn-opcion cerrar">Inicio</a>
        <a href="inicio.php"         class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenido-altas">
    <form class="form-ficha">
        <h1 class="titulo-form">EVALUACIÓN ANTROPOMÉTRICA</h1>

        <?php if ($f): ?>

        <div class="fila-doble">
            <div class="fila"><label>Cliente</label>   <input type="text" value="[<?php echo $id_cliente; ?>] <?php echo $nombre_cliente; ?>" disabled></div>
            <div class="fila"><label>Condición</label> <input type="text" value="<?php echo $f['condicion_desc']; ?>" disabled></div>
        </div>

        <h3 class="seccion-titulo">Datos generales</h3>
        <div class="fila-doble">
            <div class="fila"><label>Peso (kg)</label>  <input type="text" value="<?php echo $f['peso']; ?>"  disabled></div>
            <div class="fila"><label>Talla (cm)</label> <input type="text" value="<?php echo $f['talla']; ?>" disabled></div>
        </div>

        <h3 class="seccion-titulo">Pliegues cutáneos (mm)</h3>
        <div class="fila-doble">
            <div class="fila"><label>Tríceps</label>            <input type="text" value="<?php echo $f['triceps']; ?>"            disabled></div>
            <div class="fila"><label>Subescapular</label>       <input type="text" value="<?php echo $f['subescapular']; ?>"       disabled></div>
            <div class="fila"><label>Bíceps</label>             <input type="text" value="<?php echo $f['biceps']; ?>"             disabled></div>
            <div class="fila"><label>Cresta ilíaca</label>      <input type="text" value="<?php echo $f['crestailiaca']; ?>"       disabled></div>
            <div class="fila"><label>Supraespinal</label>       <input type="text" value="<?php echo $f['supraespinal']; ?>"       disabled></div>
            <div class="fila"><label>Abdominal</label>          <input type="text" value="<?php echo $f['abdominal']; ?>"          disabled></div>
            <div class="fila"><label>Muslo anterior</label>     <input type="text" value="<?php echo $f['muslo_anterior']; ?>"     disabled></div>
            <div class="fila"><label>Pantorrilla medial</label> <input type="text" value="<?php echo $f['pantorrilla_medial']; ?>" disabled></div>
        </div>

        <h3 class="seccion-titulo">Perímetros (cm)</h3>
        <div class="fila-doble">
            <div class="fila"><label>Brazo relajado</label>     <input type="text" value="<?php echo $f['brazo_relajado']; ?>"     disabled></div>
            <div class="fila"><label>Brazo contraído</label>    <input type="text" value="<?php echo $f['brazo_contraido']; ?>"    disabled></div>
            <div class="fila"><label>Cintura</label>            <input type="text" value="<?php echo $f['cintura']; ?>"            disabled></div>
            <div class="fila"><label>Cadera</label>             <input type="text" value="<?php echo $f['cadera']; ?>"             disabled></div>
            <div class="fila"><label>Muslo medio</label>        <input type="text" value="<?php echo $f['muslo_medio']; ?>"        disabled></div>
            <div class="fila"><label>Pantorrilla máxima</label> <input type="text" value="<?php echo $f['pantorrilla_maxima']; ?>" disabled></div>
        </div>

        <h3 class="seccion-titulo">Diámetros óseos (cm)</h3>
        <div class="fila-doble">
            <div class="fila"><label>Biestiloideo radio</label>   <input type="text" value="<?php echo $f['biestiloideo_radio']; ?>"   disabled></div>
            <div class="fila"><label>Biepicondíleo húmero</label> <input type="text" value="<?php echo $f['biepicondileo_humero']; ?>" disabled></div>
            <div class="fila"><label>Biepicondíleo fémur</label>  <input type="text" value="<?php echo $f['biepicondileo_femur']; ?>"  disabled></div>
            <div class="fila"></div>
        </div>

        <h3 class="seccion-titulo">Otros datos</h3>
        <div class="fila-doble">
            <div class="fila"><label>Bioquímica</label>         <input type="text" value="<?php echo $f['bioquimica']; ?>"         disabled></div>
            <div class="fila"><label>Evaluación clínica</label> <input type="text" value="<?php echo $f['evaluacion_clinica']; ?>" disabled></div>
        </div>

        <?php else: ?>
            <p class="estilo-auto-016">
                No hay evaluación registrada para <strong><?php echo $nombre_cliente; ?></strong>.
            </p>
        <?php endif; ?>

        <div class="fila-boton">
            <a href="b_ea.php" class="btn-actualizar">← Volver</a>
        </div>
    </form>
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