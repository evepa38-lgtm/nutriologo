<?php
include("db.php");

$mensaje = "";

/* Tomar el id_cliente */
if (isset($_GET['id_cliente']))      $id_cliente = $_GET['id_cliente'];
elseif (isset($_POST['id_cliente'])) $id_cliente = $_POST['id_cliente'];
else                                  $id_cliente = '';

/* Nombre del cliente */
$nombre_cliente = '';
if ($id_cliente != '') {
    $q = mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente = '$id_cliente'");
    $c = mysqli_fetch_assoc($q);
    if ($c) $nombre_cliente = $c['nombre'];
}

/* GUARDAR CAMBIOS */
if (isset($_POST['guardar'])) {
    $id_evaluaciones      = $_POST['id_evaluaciones'];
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

    $sql = "UPDATE bdevaluaciones SET
        id_condicion='$id_condicion',
        peso='$peso', talla='$talla',
        triceps='$triceps', subescapular='$subescapular', biceps='$biceps', crestailiaca='$crestailiaca',
        supraespinal='$supraespinal', abdominal='$abdominal', muslo_anterior='$muslo_anterior',
        pantorrilla_medial='$pantorrilla_medial', brazo_relajado='$brazo_relajado',
        brazo_contraido='$brazo_contraido', cintura='$cintura', cadera='$cadera',
        muslo_medio='$muslo_medio', pantorrilla_maxima='$pantorrilla_maxima',
        biestiloideo_radio='$biestiloideo_radio', biepicondileo_humero='$biepicondileo_humero',
        biepicondileo_femur='$biepicondileo_femur',
        bioquimica='$bioquimica', evaluacion_clinica='$evaluacion_clinica'
        WHERE id_evaluaciones='$id_evaluaciones'";

    if (mysqli_query($conexion, $sql)) {
        $mensaje = "Evaluación actualizada correctamente";
    } else {
        $mensaje = "Error: ".mysqli_error($conexion);
    }
}

/* Cargar la última evaluación de ese cliente */
$sql = "SELECT e.*
        FROM bdevaluaciones e
        INNER JOIN bdhistorial_clinico h ON e.id_historial = h.id_historial
        WHERE h.id_cliente = '$id_cliente'
        ORDER BY e.id_evaluaciones DESC
        LIMIT 1";
$f = mysqli_fetch_assoc(mysqli_query($conexion, $sql));

/* Catálogo condiciones */
$condiciones = mysqli_query($conexion, "SELECT * FROM bdcatalogo_condicion ORDER BY id_condicion");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Modificar Evaluación</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>
<img src="ima/logo.png" class="logo-esquina">
<?php if ($mensaje): ?>
<div id="toast" class="toast"><?php echo $mensaje; ?></div>
<?php endif; ?>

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
    <form class="form-ficha" method="POST">
        <h1 class="titulo-form">MODIFICAR EVALUACIÓN</h1>

        <?php if ($f): ?>

        <input type="hidden" name="id_cliente"      value="<?php echo $id_cliente; ?>">
        <input type="hidden" name="id_evaluaciones" value="<?php echo $f['id_evaluaciones']; ?>">

        <div class="fila-doble">
            <div class="fila"><label>Cliente</label> <input type="text" value="[<?php echo $id_cliente; ?>] <?php echo $nombre_cliente; ?>" disabled></div>
            <div class="fila">
                <label>Condición</label>
                <select name="id_condicion">
                    <?php while($row = mysqli_fetch_assoc($condiciones)): ?>
                        <option value="<?php echo $row['id_condicion']; ?>"
                            <?php if ($row['id_condicion'] == $f['id_condicion']) echo 'selected'; ?>>
                            <?php echo $row['descripcion']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <h3 class="seccion-titulo">Datos generales</h3>
        <div class="fila-doble">
            <div class="fila"><label>Peso (kg)</label>  <input type="number" step="0.1" name="peso"  value="<?php echo $f['peso']; ?>"></div>
            <div class="fila"><label>Talla (cm)</label> <input type="number" step="0.1" name="talla" value="<?php echo $f['talla']; ?>"></div>
        </div>

        <h3 class="seccion-titulo">Pliegues cutáneos (mm)</h3>
        <div class="fila-doble">
            <div class="fila"><label>Tríceps</label>            <input type="number" step="0.1" name="triceps"            value="<?php echo $f['triceps']; ?>"></div>
            <div class="fila"><label>Subescapular</label>       <input type="number" step="0.1" name="subescapular"       value="<?php echo $f['subescapular']; ?>"></div>
            <div class="fila"><label>Bíceps</label>             <input type="number" step="0.1" name="biceps"             value="<?php echo $f['biceps']; ?>"></div>
            <div class="fila"><label>Cresta ilíaca</label>      <input type="number" step="0.1" name="crestailiaca"       value="<?php echo $f['crestailiaca']; ?>"></div>
            <div class="fila"><label>Supraespinal</label>       <input type="number" step="0.1" name="supraespinal"       value="<?php echo $f['supraespinal']; ?>"></div>
            <div class="fila"><label>Abdominal</label>          <input type="number" step="0.1" name="abdominal"          value="<?php echo $f['abdominal']; ?>"></div>
            <div class="fila"><label>Muslo anterior</label>     <input type="number" step="0.1" name="muslo_anterior"     value="<?php echo $f['muslo_anterior']; ?>"></div>
            <div class="fila"><label>Pantorrilla medial</label> <input type="number" step="0.1" name="pantorrilla_medial" value="<?php echo $f['pantorrilla_medial']; ?>"></div>
        </div>

        <h3 class="seccion-titulo">Perímetros (cm)</h3>
        <div class="fila-doble">
            <div class="fila"><label>Brazo relajado</label>     <input type="number" step="0.1" name="brazo_relajado"     value="<?php echo $f['brazo_relajado']; ?>"></div>
            <div class="fila"><label>Brazo contraído</label>    <input type="number" step="0.1" name="brazo_contraido"    value="<?php echo $f['brazo_contraido']; ?>"></div>
            <div class="fila"><label>Cintura</label>            <input type="number" step="0.1" name="cintura"            value="<?php echo $f['cintura']; ?>"></div>
            <div class="fila"><label>Cadera</label>             <input type="number" step="0.1" name="cadera"             value="<?php echo $f['cadera']; ?>"></div>
            <div class="fila"><label>Muslo medio</label>        <input type="number" step="0.1" name="muslo_medio"        value="<?php echo $f['muslo_medio']; ?>"></div>
            <div class="fila"><label>Pantorrilla máxima</label> <input type="number" step="0.1" name="pantorrilla_maxima" value="<?php echo $f['pantorrilla_maxima']; ?>"></div>
        </div>

        <h3 class="seccion-titulo">Diámetros óseos (cm)</h3>
        <div class="fila-doble">
            <div class="fila"><label>Biestiloideo radio</label>   <input type="number" step="0.1" name="biestiloideo_radio"   value="<?php echo $f['biestiloideo_radio']; ?>"></div>
            <div class="fila"><label>Biepicondíleo húmero</label> <input type="number" step="0.1" name="biepicondileo_humero" value="<?php echo $f['biepicondileo_humero']; ?>"></div>
            <div class="fila"><label>Biepicondíleo fémur</label>  <input type="number" step="0.1" name="biepicondileo_femur"  value="<?php echo $f['biepicondileo_femur']; ?>"></div>
            <div class="fila"></div>
        </div>

        <h3 class="seccion-titulo">Otros datos</h3>
        <div class="fila-doble">
            <div class="fila"><label>Bioquímica</label>         <input type="text" name="bioquimica"         value="<?php echo $f['bioquimica']; ?>"></div>
            <div class="fila"><label>Evaluación clínica</label> <input type="text" name="evaluacion_clinica" value="<?php echo $f['evaluacion_clinica']; ?>"></div>
        </div>

        <div class="fila-boton">
            <input type="submit" name="guardar" value="Actualizar">
            <a href="b_ea.php" class="btn-actualizar estilo-auto-004">← Volver</a>
        </div>

        <?php else: ?>
            <p class="estilo-auto-016">
                No hay evaluación registrada para <strong><?php echo $nombre_cliente; ?></strong>.<br>
                Primero da de alta una evaluación.
            </p>
            <div class="fila-boton">
                <a href="a_ea.php?id_cliente=<?php echo $id_cliente; ?>" class="btn-actualizar">+ Dar de alta</a>
                <a href="b_ea.php" class="btn-actualizar estilo-auto-004">← Volver</a>
            </div>
        <?php endif; ?>

    </form>
</div>

<script>
function toggleMenu() {
    var menu = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}

setTimeout(() => {
    let toast = document.getElementById("toast");
    if (toast) { toast.style.opacity = "0"; setTimeout(() => toast.remove(), 500); }
}, 4000);
</script>

</body>
</html>