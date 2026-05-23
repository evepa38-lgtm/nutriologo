<?php
include("db.php");

$mensaje = "";

if (isset($_GET['id']))      $id = $_GET['id'];
elseif(isset($_POST['id'])) $id = $_POST['id'];

if ($_POST && isset($_POST['guardar'])) {
    $heredofamiliares     = $_POST['heredofamiliares'];
    $per_patologicas      = $_POST['per_patologicas'];
    $no_patologicas       = $_POST['no_patologicas'];
    $medicamentos         = $_POST['medicamentos'];
    $suplementos          = $_POST['suplementos'];
    $otros                = isset($_POST['otros']) ? $_POST['otros'] : '';

    $fatiga                  = isset($_POST['fatiga'])                  ? 1 : 0;
    $mareos                  = isset($_POST['mareos'])                  ? 1 : 0;
    $alteraciones_digestivas = isset($_POST['alteraciones_digestivas']) ? 1 : 0;
    $dolor_articular         = isset($_POST['dolor_articular'])         ? 1 : 0;
    $caida_cabello           = isset($_POST['caida_cabello'])           ? 1 : 0;
    $ansiedad                = isset($_POST['ansiedad'])                ? 1 : 0;
    $somnolencia             = isset($_POST['somnolencia'])             ? 1 : 0;

    // Agarrar el id_malestares del registro más reciente
    $r = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT id_malestares FROM bdantecedentes WHERE id_cliente='$id' ORDER BY id_antecedentes DESC LIMIT 1"));
    $id_malestares = $r['id_malestares'];

    mysqli_query($conexion, "UPDATE bdcatalogo_malestares SET
        fatiga=$fatiga, mareos=$mareos,
        alteraciones_digestivas=$alteraciones_digestivas,
        dolor_articular=$dolor_articular,
        caida_cabello=$caida_cabello,
        ansiedad=$ansiedad,
        somnolencia=$somnolencia,
        otros='$otros'
        WHERE id_malestares='$id_malestares'");

    if(mysqli_query($conexion, "UPDATE bdantecedentes SET
        heredofamiliares='$heredofamiliares',
        per_patologicas='$per_patologicas',
        no_patologicas='$no_patologicas',
        medicamentos='$medicamentos',
        suplementos='$suplementos'
        WHERE id_cliente='$id' AND id_malestares='$id_malestares'"))
        $mensaje = "Antecedentes actualizados correctamente";
}

// Cargar datos del registro más reciente
$sql = "SELECT a.*, m.fatiga, m.mareos, m.alteraciones_digestivas,
               m.dolor_articular, m.caida_cabello, m.ansiedad,
               m.somnolencia, m.otros
        FROM bdantecedentes a
        LEFT JOIN bdcatalogo_malestares m ON a.id_malestares = m.id_malestares
        WHERE a.id_cliente = '$id'
        ORDER BY a.id_antecedentes DESC LIMIT 1";
$f = mysqli_fetch_assoc(mysqli_query($conexion, $sql));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Modificar Antecedentes</title>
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
        <a href="b_ant.php" class="btn-opcion cerrar">Volver</a>
        <a href="b_ant.php" class="btn-opcion">Buscar</a>
        <a href="inicio.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenido-altas">
    <div class="contenedor-flex">

        <form class="form-ficha" method="POST">
            <h1 class="titulo-form">MODIFICAR ANTECEDENTES</h1>

            <input type="hidden" name="id"      value="<?php echo $id; ?>">
            <input type="hidden" name="guardar" value="1">

            <div class="fila">
                <label>ID Cliente</label>
                <input type="text" value="<?php echo $id; ?>" disabled>
            </div>

            <div class="fila">
                <label>Heredofamiliares</label>
                <textarea name="heredofamiliares"><?php echo htmlspecialchars($f['heredofamiliares'] ?? ''); ?></textarea>
            </div>

            <div class="fila">
                <label>Personales Patológicas</label>
                <textarea name="per_patologicas"><?php echo htmlspecialchars($f['per_patologicas'] ?? ''); ?></textarea>
            </div>

            <div class="fila">
                <label>No Patológicas</label>
                <textarea name="no_patologicas"><?php echo htmlspecialchars($f['no_patologicas'] ?? ''); ?></textarea>
            </div>

            <div class="fila">
                <label>Medicamentos</label>
                <textarea name="medicamentos"><?php echo htmlspecialchars($f['medicamentos'] ?? ''); ?></textarea>
            </div>

            <div class="fila">
                <label>Suplementos</label>
                <textarea name="suplementos"><?php echo htmlspecialchars($f['suplementos'] ?? ''); ?></textarea>
            </div>

            <div class="fila-malestares">
                <label>Malestares</label>
                <div class="grid-checkbox">
                    <label class="check-item"><input type="checkbox" name="fatiga" value="1" <?php if(!empty($f['fatiga'])) echo 'checked'; ?>> Fatiga</label>
                    <label class="check-item"><input type="checkbox" name="mareos" value="1" <?php if(!empty($f['mareos'])) echo 'checked'; ?>> Mareos</label>
                    <label class="check-item"><input type="checkbox" name="alteraciones_digestivas" value="1" <?php if(!empty($f['alteraciones_digestivas'])) echo 'checked'; ?>> Alteraciones Digestivas</label>
                    <label class="check-item"><input type="checkbox" name="dolor_articular" value="1" <?php if(!empty($f['dolor_articular'])) echo 'checked'; ?>> Dolor Articular</label>
                    <label class="check-item"><input type="checkbox" name="caida_cabello" value="1" <?php if(!empty($f['caida_cabello'])) echo 'checked'; ?>> Caída de Cabello</label>
                    <label class="check-item"><input type="checkbox" name="ansiedad" value="1" <?php if(!empty($f['ansiedad'])) echo 'checked'; ?>> Ansiedad</label>
                    <label class="check-item"><input type="checkbox" name="somnolencia" value="1" <?php if(!empty($f['somnolencia'])) echo 'checked'; ?>> Somnolencia</label>
                </div>
            </div>

            <div class="fila">
                <label>Otros malestares</label>
                <input type="text" name="otros" value="<?php echo htmlspecialchars($f['otros'] ?? ''); ?>">
            </div>

            <div class="fila-boton">
                <input type="submit" value="Actualizar">
                <a href="b_ant.php" class="btn-actualizar estilo-auto-004">← Volver</a>
            </div>
        </form>
    </div>
</div>

<script>
function toggleMenu() {
    var menu  = document.getElementById("sidebar");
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