<html>
    <head>
        <link href="eu.css" rel="stylesheet" type="text/css">
        <meta charset="utf-8">
    </head>
<body>
<img src="ima/logo.png" class="logo-esquina">
<?php
include("db.php");

$mensaje = ""; 

if (isset($_GET['id'])) {
    $id = $_GET['id'];
} elseif (isset($_POST['id'])) {
    $id = $_POST['id'];
}

if ($_POST) {
    $nombre = $_POST['nombre'];
    $fecha = $_POST['fecha'];
    $celular = $_POST['celular'];
    $correo = $_POST['correo'];
    $edad = $_POST['edad'];
    $sexo = $_POST['sexo'];
    $nacionalidad = $_POST['nacionalidad'];
    $ocupacion = $_POST['ocupacion'];
    $religion = $_POST['religion'];

    $sql_update = "UPDATE dbclientes SET 
        nombre='$nombre',
        fecha_nacimiento='$fecha',
        celular='$celular',
        correo='$correo',
        edad='$edad',
        sexo='$sexo',
        nacionalidad='$nacionalidad',
        ocupacion='$ocupacion',
        religion='$religion'
        WHERE id_cliente='$id'";

    if (mysqli_query($conexion, $sql_update)) {
        $mensaje = "Datos actualizados correctamente";
    }
}

$sql = "SELECT * FROM dbclientes WHERE id_cliente = '$id'";
$resultado = mysqli_query($conexion, $sql);
$fila = mysqli_fetch_assoc($resultado);
?>
<?php if ($mensaje != "") { ?>
    <div id="toast" class="toast">
        <?php echo $mensaje; ?>
    </div>
<?php } ?>
<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="home.php" class="btn-opcion cerrar">Inicio</a>
        <a href="altas.php" class="btn-opcion">Altas</a>
        <a href="bajas.php" class="btn-opcion">Bajas</a>
        <a href="modificaciones.php" class="btn-opcion">Modificaciones</a>
        <a href="consultas.php" class="btn-opcion">Consultas</a>
        <a href="inicio.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>
<form class="form-ficha" method="POST">
    <h1 class="titulo-form">CLIENTE</h1>

    <!-- ID visible -->
    <div class="fila">
        <label>ID</label>
        <input type="text" value="<?php echo $fila['id_cliente']; ?>" disabled>
    </div>

    <!-- ID oculto -->
    <input type="hidden" name="id" value="<?php echo $fila['id_cliente']; ?>">

    <div class="fila">
        <label>Nombre</label>
        <input type="text" name="nombre" value="<?php echo $fila['nombre']; ?>">
    </div>

    <div class="fila">
        <label>Fecha</label>
        <input type="date" name="fecha" value="<?php echo $fila['fecha_nacimiento']; ?>">
    </div>

    <div class="fila">
        <label>Celular</label>
        <input type="text" name="celular" value="<?php echo $fila['celular']; ?>">
    </div>

    <div class="fila">
        <label>Correo</label>
        <input type="text" name="correo" value="<?php echo $fila['correo']; ?>">
    </div>

    <div class="fila">
        <label>Edad</label>
        <input type="text" name="edad" value="<?php echo $fila['edad']; ?>">
    </div>

    <div class="fila">
        <label>Sexo</label>
        <input type="text" name="sexo" value="<?php echo $fila['sexo']; ?>">
    </div>

    <div class="fila">
        <label>Nacionalidad</label>
        <input type="text" name="nacionalidad" value="<?php echo $fila['nacionalidad']; ?>">
    </div>

    <div class="fila">
        <label>Ocupación</label>
        <input type="text" name="ocupacion" value="<?php echo $fila['ocupacion']; ?>">
    </div>

    <div class="fila">
        <label>Religión</label>
        <input type="text" name="religion" value="<?php echo $fila['religion']; ?>">
    </div>

    <button type="submit" class="btn-actualizar">Actualizar</button>
    
    <a href="modificaciones.php" class="btn-actualizar">Atrás</a>
</form>
<script>
setTimeout(() => {
    let toast = document.getElementById("toast");
    if (toast) {
        toast.style.opacity = "0";
        setTimeout(() => toast.remove(), 500);
    }
}, 5000);
</script>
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
</html>
