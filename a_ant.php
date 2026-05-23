<?php
require_once("db.php");

// Si llega POST, guardar y redirigir
if ($_POST && isset($_POST['id_cliente'])) {

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    function generarID($prefijo) {
        return $prefijo . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
    }

    $id_cliente       = mysqli_real_escape_string($conexion, $_POST['id_cliente']);
    $heredofamiliares = mysqli_real_escape_string($conexion, $_POST['heredofamiliares'] ?? '');
    $per_patologicas  = mysqli_real_escape_string($conexion, $_POST['per_patologicas']  ?? '');
    $no_patologicas   = mysqli_real_escape_string($conexion, $_POST['no_patologicas']   ?? '');
    $medicamentos     = mysqli_real_escape_string($conexion, $_POST['medicamentos']     ?? '');
    $suplementos      = mysqli_real_escape_string($conexion, $_POST['suplementos']      ?? '');
    $otros            = mysqli_real_escape_string($conexion, $_POST['otros']            ?? '');

    $fatiga                  = isset($_POST['fatiga'])                  ? 1 : 0;
    $mareos                  = isset($_POST['mareos'])                  ? 1 : 0;
    $alteraciones_digestivas = isset($_POST['alteraciones_digestivas']) ? 1 : 0;
    $dolor_articular         = isset($_POST['dolor_articular'])         ? 1 : 0;
    $caida_cabello           = isset($_POST['caida_cabello'])           ? 1 : 0;
    $ansiedad                = isset($_POST['ansiedad'])                ? 1 : 0;
    $somnolencia             = isset($_POST['somnolencia'])             ? 1 : 0;

    try {
        mysqli_begin_transaction($conexion);

        $id_antecedentes = generarID("A");
        $id_malestares   = generarID("M");

        mysqli_query($conexion, "SET FOREIGN_KEY_CHECKS=0");

        mysqli_query($conexion, "INSERT INTO bdantecedentes 
            (id_antecedentes, id_cliente, heredofamiliares, per_patologicas, no_patologicas, medicamentos, suplementos, id_malestares)
            VALUES 
            ('$id_antecedentes', '$id_cliente', '$heredofamiliares', '$per_patologicas', '$no_patologicas', '$medicamentos', '$suplementos', '$id_malestares')");

        mysqli_query($conexion, "INSERT INTO bdcatalogo_malestares 
            (id_malestares, fatiga, mareos, alteraciones_digestivas, dolor_articular, caida_cabello, ansiedad, somnolencia, otros)
            VALUES 
            ('$id_malestares', $fatiga, $mareos, $alteraciones_digestivas, $dolor_articular, $caida_cabello, $ansiedad, $somnolencia, '$otros')");

        mysqli_query($conexion, "SET FOREIGN_KEY_CHECKS=1");

        mysqli_commit($conexion);

        header("Location: b_ant.php?ok=1");
        exit();

    } catch (Exception $e) {
        mysqli_rollback($conexion);
        $error = $e->getMessage();
    }
}

$id_preseleccionado = $_GET['id'] ?? '';
$clientes = mysqli_query($conexion, "SELECT * FROM dbclientes");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Alta Antecedentes</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>
<img src="ima/logo.png" class="logo-esquina">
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

<?php if (isset($error)): ?>
    <div class="estilo-auto-002">
        ERROR: <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<div class="contenido-altas">
    <div class="contenedor-flex">

        <form method="POST" action="a_ant.php?id=<?php echo htmlspecialchars($id_preseleccionado); ?>" class="form-ficha">
            <h1 class="titulo-form">ANTECEDENTES</h1>

            <div class="fila">
                <label>Cliente</label>
                <?php if ($id_preseleccionado): ?>
                    <?php 
                    $id_seguro = mysqli_real_escape_string($conexion, $id_preseleccionado);
                    $c = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente='$id_seguro'")); 
                    ?>
                    <input type="text" value="[<?php echo htmlspecialchars($id_preseleccionado); ?>] <?php echo htmlspecialchars($c['nombre'] ?? 'Desconocido'); ?>" disabled>
                    <input type="hidden" name="id_cliente" value="<?php echo htmlspecialchars($id_preseleccionado); ?>">
                <?php else: ?>
                    <select name="id_cliente" required>
                        <option value="">Seleccionar</option>
                        <?php while($row = mysqli_fetch_assoc($clientes)) { ?>
                            <option value="<?php echo $row['id_cliente']; ?>">
                                <?php echo htmlspecialchars($row['id_cliente']); ?> - <?php echo htmlspecialchars($row['nombre']); ?>
                            </option>
                        <?php } ?>
                    </select>
                <?php endif; ?>
            </div>

            <div class="fila">
                <label>Antecedentes Heredofamiliares</label>
                <textarea name="heredofamiliares" rows="3"></textarea>
            </div>

            <div class="fila">
                <label>Personales Patológicas</label>
                <textarea name="per_patologicas" rows="3"></textarea>
            </div>

            <div class="fila">
                <label>No Patológicas</label>
                <textarea name="no_patologicas" rows="3"></textarea>
            </div>

            <div class="fila">
                <label>Medicamentos</label>
                <textarea name="medicamentos" rows="3"></textarea>
            </div>

            <div class="fila">
                <label>Suplementos</label>
                <textarea name="suplementos" rows="3"></textarea>
            </div>

            <div class="fila-malestares">
                <label>Malestares</label>
                <div class="grid-checkbox">
                    <label class="check-item"><input type="checkbox" name="fatiga" value="1"> Fatiga</label>
                    <label class="check-item"><input type="checkbox" name="mareos" value="1"> Mareos</label>
                    <label class="check-item"><input type="checkbox" name="alteraciones_digestivas" value="1"> Alteraciones Digestivas</label>
                    <label class="check-item"><input type="checkbox" name="dolor_articular" value="1"> Dolor Articular</label>
                    <label class="check-item"><input type="checkbox" name="caida_cabello" value="1"> Caída de Cabello</label>
                    <label class="check-item"><input type="checkbox" name="ansiedad" value="1"> Ansiedad</label>
                    <label class="check-item"><input type="checkbox" name="somnolencia" value="1"> Somnolencia</label>
                </div>
            </div>

            <div class="fila">
                <label>Otros malestares</label>
                <input type="text" name="otros">
            </div>

            <div class="fila-boton">
                <input type="submit" name="guardar" value="Guardar">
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
</script>
</body>
</html>