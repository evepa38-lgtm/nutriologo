<?php
include("db.php");

if (isset($_GET['id'])) $id = $_GET['id'];
else die("Error: No se recibió el ID del cliente.");

// Paso 1: traer antecedentes del registro más reciente
$sql = "SELECT a.heredofamiliares, a.per_patologicas, a.no_patologicas,
               a.medicamentos, a.suplementos, a.id_malestares,
               c.nombre
        FROM bdantecedentes a
        LEFT JOIN dbclientes c ON a.id_cliente = c.id_cliente
        WHERE a.id_cliente = '$id'
        ORDER BY a.id_antecedentes DESC LIMIT 1";
$f = mysqli_fetch_assoc(mysqli_query($conexion, $sql));

// Paso 2: buscar malestares con el id_malestares del registro más reciente
$m = null;
if ($f && !empty($f['id_malestares'])) {
    $id_mal = mysqli_real_escape_string($conexion, $f['id_malestares']);
    $m = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT * FROM bdcatalogo_malestares WHERE id_malestares = '$id_mal'"));
}

$c = ['nombre' => $f['nombre'] ?? ''];

$m_list = [];
if ($m) {
    if (!empty($m['fatiga']))                  $m_list[] = "Fatiga";
    if (!empty($m['mareos']))                  $m_list[] = "Mareos";
    if (!empty($m['alteraciones_digestivas'])) $m_list[] = "Alteraciones Digestivas";
    if (!empty($m['dolor_articular']))         $m_list[] = "Dolor Articular";
    if (!empty($m['caida_cabello']))           $m_list[] = "Caída de Cabello";
    if (!empty($m['ansiedad']))                $m_list[] = "Ansiedad";
    if (!empty($m['somnolencia']))             $m_list[] = "Somnolencia";
}
$malestares_texto = implode(", ", $m_list);
if ($m && !empty($m['otros'])) {
    $malestares_texto .= ($malestares_texto ? " | Otros: " : "Otros: ") . $m['otros'];
}
if (empty($malestares_texto)) $malestares_texto = "Ninguno seleccionado";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ver Antecedentes</title>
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

<div class="contenido-altas">
    <div class="contenedor-flex">
        <form class="form-ficha">
            <h1 class="titulo-form">DATOS GUARDADOS</h1>

            <?php if ($f): ?>

                <div class="fila">
                    <label>Nombre del Paciente</label>
                    <input type="text" value="<?php echo htmlspecialchars($f['nombre'] ?? ''); ?>" disabled>
                </div>

                <div class="fila">
                    <label>Heredofamiliares</label>
                    <textarea rows="3" disabled><?php echo htmlspecialchars($f['heredofamiliares'] ?? ''); ?></textarea>
                </div>

                <div class="fila">
                    <label>Pers. Patológicas</label>
                    <textarea rows="3" disabled><?php echo htmlspecialchars($f['per_patologicas'] ?? ''); ?></textarea>
                </div>

                <div class="fila">
                    <label>No Patológicas</label>
                    <textarea rows="3" disabled><?php echo htmlspecialchars($f['no_patologicas'] ?? ''); ?></textarea>
                </div>

                <div class="fila">
                    <label>Medicamentos</label>
                    <textarea rows="2" disabled><?php echo htmlspecialchars($f['medicamentos'] ?? ''); ?></textarea>
                </div>

                <div class="fila">
                    <label>Suplementos</label>
                    <textarea rows="2" disabled><?php echo htmlspecialchars($f['suplementos'] ?? ''); ?></textarea>
                </div>

                <div class="fila">
                    <label>Malestares Seleccionados</label>
                    <input type="text" value="<?php echo htmlspecialchars($malestares_texto); ?>" disabled>
                </div>

            <?php else: ?>
                <div class="estilo-auto-031">
                    <h3>No se encontraron datos</h3>
                    <p>El cliente con ID <?php echo htmlspecialchars($id); ?> no tiene antecedentes registrados.</p>
                </div>
            <?php endif; ?>

            <div class="fila-boton">
                <a href="b_ant.php" class="btn-actualizar">Regresar</a>
            </div>
        </form>
    </div>
</div>

<script>
function toggleMenu() {
    var menu  = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo") ;
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}
</script>

</body>
</html>