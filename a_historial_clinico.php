<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Historial Clínico</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>

<img src="ima/logo.png" class="logo-esquina">

    <button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="bh.php" class="btn-opcion cerrar">Volver</a>
        <a href="bh.php" class="btn-opcion">Buscar</a>
        <a href="inicio.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>
<?php
require_once("db.php");

$id_preseleccionado = $_GET['id'] ?? '';

$clientes = mysqli_query($conexion, "SELECT * FROM dbclientes");
$estres   = mysqli_query($conexion, "SELECT * FROM bdestres");
$habitos  = mysqli_query($conexion, "SELECT * FROM bdhabitos");
?>

<div class="contenido-altas">
    <div class="contenedor-flex">

        <form method="POST" class="form-ficha">
            <h1 class="titulo-form">HISTORIAL CLÍNICO</h1>

            <div class="fila">
                <label>Cliente</label>
                <?php if ($id_preseleccionado): ?>
                    <?php $c = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente='$id_preseleccionado'")); ?>
                    <input type="text" value="[<?php echo $id_preseleccionado; ?>] <?php echo $c['nombre']; ?>" disabled>
                    <input type="hidden" name="id_cliente" value="<?php echo $id_preseleccionado; ?>">
                <?php else: ?>
                <select name="id_cliente" required>
                    <option value="">Seleccionar</option>
                    <?php while($row = mysqli_fetch_assoc($clientes)) { ?>
                        <option value="<?php echo $row['id_cliente']; ?>">
                            <?php echo $row['id_cliente']; ?>
                        </option>
                    <?php } ?>
                </select>
                <?php endif; ?>
            </div>

            <div class="fila">
                <label>Fecha</label>
                <input type="date" name="fecha">
            </div>

            <div class="fila">
                <label>Horas de sueño</label>
                <input type="number" name="hora_sueno">
            </div>

            <div class="fila">
                <label>Nivel de estrés</label>
                <select name="id_estres">
                    <option value="">Seleccionar</option>
                    <?php while($row = mysqli_fetch_assoc($estres)) { ?>
                        <option value="<?php echo $row['id_estres']; ?>">
                            <?php echo $row['descripcion']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="fila">
                <label>Actividad física</label>
                <input type="text" name="actividad_fisica">
            </div>

            <div class="fila">
                <label>Hábitos</label>
                <select name="id_habitos">
                    <option value="">Seleccionar</option>
                    <?php while($row = mysqli_fetch_assoc($habitos)) { ?>
                        <option value="<?php echo $row['id_habitos']; ?>">
                            <?php echo $row['alcohol']." / ".$row['tabaco']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="fila">
                <label>Alergias</label>
                <input type="text" name="alergias">
            </div>

            <div class="fila">
                <label>Intolerancia</label>
                <input type="text" name="intolerancia">
            </div>

            <div class="fila">
                <label>Cirugías recientes</label>
                <input type="text" name="cirugias_recientes">
            </div>

            <div class="fila">
                <label>Lesiones recientes</label>
                <input type="text" name="lesiones_recientes">
            </div>

            <div class="fila">
                <label>Última desparasitación</label>
                <input type="date" name="ult_desparasitadas">
            </div>

            <div class="fila-boton">
                <input type="submit" name="guardar" value="Guardar">
            </div>

        </form>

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
<?php
if(isset($_POST['guardar'])){

$id_historial = "H".rand(100,999);

$id_cliente = $_POST['id_cliente'];
$fecha = $_POST['fecha'];
$hora_sueno = $_POST['hora_sueno'];
$id_estres = $_POST['id_estres'];
$actividad_fisica = $_POST['actividad_fisica'];
$id_habitos = $_POST['id_habitos'];
$alergias = $_POST['alergias'];
$intolerancia = $_POST['intolerancia'];
$cirugias = $_POST['cirugias_recientes'];
$lesiones = $_POST['lesiones_recientes'];
$desparasitadas = $_POST['ult_desparasitadas'];

$sql = "INSERT INTO bdhistorial_clinico 
VALUES 
('$id_historial','$id_cliente','$fecha','$hora_sueno','$id_estres','$actividad_fisica','$id_habitos','$alergias','$intolerancia','$cirugias','$lesiones','$desparasitadas')";

mysqli_query($conexion, $sql);

echo "<script>alert('Guardado correctamente');</script>";
}

?>
</body>
</html>