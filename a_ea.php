<?php
require_once("db.php");

/* Recibimos el id_cliente (viene del botón Alta de la tabla) */
$id_cliente = isset($_GET['id_cliente']) ? $_GET['id_cliente'] : '';

/* Buscamos el nombre del cliente para mostrarlo */
$nombre_cliente = '';
if ($id_cliente != '') {
    $q = mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente = '$id_cliente'");
    $c = mysqli_fetch_assoc($q);
    if ($c) $nombre_cliente = $c['nombre'];
}

/* Buscamos automáticamente su historial clínico (el más reciente) */
$id_historial_auto = '';
if ($id_cliente != '') {
    $q = mysqli_query($conexion, "SELECT id_historial FROM bdhistorial_clinico WHERE id_cliente = '$id_cliente' ORDER BY id_historial DESC LIMIT 1");
    $h = mysqli_fetch_assoc($q);
    if ($h) $id_historial_auto = $h['id_historial'];
}

/* GUARDAR */
if (isset($_POST['guardar'])) {

    $id_evaluaciones      = "E".rand(100,999);
    $id_historial         = $_POST['id_historial'];
    $id_condicion         = $_POST['id_condicion'];
    $peso                 = $_POST['peso'];
    $talla                = $_POST['talla'];
    $triceps              = $_POST['triceps'];
    $subescapular         = $_POST['subescapular'];
    $biceps               = $_POST['biceps'];
    $crestailiaca         = $_POST['crestailiaca'];
    $supraespinal         = $_POST['supraespinal'];
    $abdominal            = $_POST['abdominal'];
    $muslo_anterior       = $_POST['muslo_anterior'];
    $pantorrilla_medial   = $_POST['pantorrilla_medial'];
    $brazo_relajado       = $_POST['brazo_relajado'];
    $brazo_contraido      = $_POST['brazo_contraido'];
    $cintura              = $_POST['cintura'];
    $cadera               = $_POST['cadera'];
    $muslo_medio          = $_POST['muslo_medio'];
    $pantorrilla_maxima   = $_POST['pantorrilla_maxima'];
    $biestiloideo_radio   = $_POST['biestiloideo_radio'];
    $biepicondileo_humero = $_POST['biepicondileo_humero'];
    $biepicondileo_femur  = $_POST['biepicondileo_femur'];
    $bioquimica           = $_POST['bioquimica'];
    $evaluacion_clinica   = $_POST['evaluacion_clinica'];

    $sql = "INSERT INTO bdevaluaciones (
        id_evaluaciones, id_condicion, peso, talla, triceps, subescapular, biceps, crestailiaca,
        supraespinal, abdominal, muslo_anterior, pantorrilla_medial, brazo_relajado, brazo_contraido,
        cintura, cadera, muslo_medio, pantorrilla_maxima, biestiloideo_radio, biepicondileo_humero,
        biepicondileo_femur, bioquimica, evaluacion_clinica, id_historial
    ) VALUES (
        '$id_evaluaciones', '$id_condicion', '$peso', '$talla', '$triceps', '$subescapular', '$biceps', '$crestailiaca',
        '$supraespinal', '$abdominal', '$muslo_anterior', '$pantorrilla_medial', '$brazo_relajado', '$brazo_contraido',
        '$cintura', '$cadera', '$muslo_medio', '$pantorrilla_maxima', '$biestiloideo_radio', '$biepicondileo_humero',
        '$biepicondileo_femur', '$bioquimica', '$evaluacion_clinica', '$id_historial'
    )";

    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('Evaluación registrada correctamente'); window.location='b_ea.php';</script>";
    } else {
        echo "<script>alert('Error al guardar: ".mysqli_error($conexion)."');</script>";
    }
}

/* Catálogo de condiciones (este sí se elige) */
$condiciones = mysqli_query($conexion, "SELECT * FROM bdcatalogo_condicion ORDER BY id_condicion");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Alta de Evaluación</title>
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
        <a href="home.php" class="btn-opcion cerrar">Inicio</a>
        <a href="inicio.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenido-altas">
    <div class="contenedor-flex">

        <form method="POST" class="form-ficha">
            <h1 class="titulo-form">ALTA DE EVALUACIÓN</h1>

            <?php if ($id_historial_auto == ''): ?>
                <p class="estilo-auto-003">
                    ⚠️ Este cliente no tiene historial clínico registrado.<br>
                    Primero crea su historial clínico antes de hacer la evaluación.
                </p>
                <div class="fila-boton">
                    <a href="b_ea.php" class="btn-actualizar">← Volver</a>
                </div>
            <?php else: ?>

            <!-- ID del historial oculto, se guarda automáticamente -->
            <input type="hidden" name="id_historial" value="<?php echo $id_historial_auto; ?>">

            <div class="fila-doble">
                <div class="fila">
                    <label>Cliente</label>
                    <input type="text" value="[<?php echo $id_cliente; ?>] <?php echo $nombre_cliente; ?>" disabled>
                </div>
                <div class="fila">
                    <label>Condición</label>
                    <select name="id_condicion" required>
                        <option value="">Seleccionar</option>
                        <?php while($row = mysqli_fetch_assoc($condiciones)) { ?>
                            <option value="<?php echo $row['id_condicion']; ?>">
                                <?php echo $row['descripcion']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <h3 class="seccion-titulo">Datos generales</h3>
            <div class="fila-doble">
                <div class="fila"><label>Peso (kg)</label>  <input type="number" step="0.1" name="peso"  value="0"></div>
                <div class="fila"><label>Talla (cm)</label> <input type="number" step="0.1" name="talla" value="0"></div>
            </div>

            <h3 class="seccion-titulo">Pliegues cutáneos (mm)</h3>
            <div class="fila-doble">
                <div class="fila"><label>Tríceps</label>            <input type="number" step="0.1" name="triceps"            value="0"></div>
                <div class="fila"><label>Subescapular</label>       <input type="number" step="0.1" name="subescapular"       value="0"></div>
                <div class="fila"><label>Bíceps</label>             <input type="number" step="0.1" name="biceps"             value="0"></div>
                <div class="fila"><label>Cresta ilíaca</label>      <input type="number" step="0.1" name="crestailiaca"       value="0"></div>
                <div class="fila"><label>Supraespinal</label>       <input type="number" step="0.1" name="supraespinal"       value="0"></div>
                <div class="fila"><label>Abdominal</label>          <input type="number" step="0.1" name="abdominal"          value="0"></div>
                <div class="fila"><label>Muslo anterior</label>     <input type="number" step="0.1" name="muslo_anterior"     value="0"></div>
                <div class="fila"><label>Pantorrilla medial</label> <input type="number" step="0.1" name="pantorrilla_medial" value="0"></div>
            </div>

            <h3 class="seccion-titulo">Perímetros (cm)</h3>
            <div class="fila-doble">
                <div class="fila"><label>Brazo relajado</label>     <input type="number" step="0.1" name="brazo_relajado"     value="0"></div>
                <div class="fila"><label>Brazo contraído</label>    <input type="number" step="0.1" name="brazo_contraido"    value="0"></div>
                <div class="fila"><label>Cintura</label>            <input type="number" step="0.1" name="cintura"            value="0"></div>
                <div class="fila"><label>Cadera</label>             <input type="number" step="0.1" name="cadera"             value="0"></div>
                <div class="fila"><label>Muslo medio</label>        <input type="number" step="0.1" name="muslo_medio"        value="0"></div>
                <div class="fila"><label>Pantorrilla máxima</label> <input type="number" step="0.1" name="pantorrilla_maxima" value="0"></div>
            </div>

            <h3 class="seccion-titulo">Diámetros óseos (cm)</h3>
            <div class="fila-doble">
                <div class="fila"><label>Biestiloideo radio</label>   <input type="number" step="0.1" name="biestiloideo_radio"   value="0"></div>
                <div class="fila"><label>Biepicondíleo húmero</label> <input type="number" step="0.1" name="biepicondileo_humero" value="0"></div>
                <div class="fila"><label>Biepicondíleo fémur</label>  <input type="number" step="0.1" name="biepicondileo_femur"  value="0"></div>
                <div class="fila"></div>
            </div>

            <h3 class="seccion-titulo">Otros datos</h3>
            <div class="fila-doble">
                <div class="fila"><label>Bioquímica</label>         <input type="text" name="bioquimica"         value=""></div>
                <div class="fila"><label>Evaluación clínica</label> <input type="text" name="evaluacion_clinica" value=""></div>
            </div>

            <div class="fila-boton">
                <input type="submit" name="guardar" value="Guardar">
                <a href="b_ea.php" class="btn-actualizar estilo-auto-004">← Volver</a>
            </div>

            <?php endif; ?>

        </form>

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