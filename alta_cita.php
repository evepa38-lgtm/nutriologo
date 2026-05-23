<?php
require_once("db.php");

$mensaje_error = "";
$mensaje_ok    = "";

/* GUARDAR */
if (isset($_POST['guardar'])) {

    $nombre_ingresado = trim($_POST['nombre_cliente']);
    $id_plan          = $_POST['id_plan'];
    $motivo           = $_POST['motivo'];
    $fecha            = $_POST['fecha'];
    $hora             = $_POST['hora'];
    $duracion         = $_POST['duracion'];

    /* Validar que el cliente esté en la BD */
    $busca = mysqli_query($conexion, "SELECT id_cliente FROM dbclientes WHERE LOWER(nombre) = LOWER('$nombre_ingresado') LIMIT 1");

    if (mysqli_num_rows($busca) == 0) {
        $mensaje_error = "El cliente \"$nombre_ingresado\" no está registrado. Primero debe darse de alta en la sección de Clientes.";
    } else {
        $cliente = mysqli_fetch_assoc($busca);
        $id_cliente = $cliente['id_cliente'];

        /* Validar que no haya otra cita a la misma hora */
        $check = mysqli_query($conexion, "SELECT id_cita FROM bdcitas WHERE fecha='$fecha' AND hora='$hora'");
        if (mysqli_num_rows($check) > 0) {
            $mensaje_error = "Ya hay una cita registrada en esa fecha y hora. Elige otro horario.";
        } else {
            $id_cita = "C".rand(100,999);
            /* id_tipo_cita lo dejamos vacío porque ya no se usa */
            $sql = "INSERT INTO bdcitas (id_cita, id_cliente, id_plan, motivo, fecha, hora, duracion, id_tipo_cita)
                    VALUES ('$id_cita','$id_cliente','$id_plan','$motivo','$fecha','$hora','$duracion','')";

            if (mysqli_query($conexion, $sql)) {
                $id_hc = "HC".rand(100,999);
                mysqli_query($conexion, "INSERT INTO bdhistorial_citas (id_historialc, id_cita, proximo, cancelada, completada) VALUES ('$id_hc','$id_cita',1,0,0)");
                echo "<script>alert('Cita registrada correctamente'); window.location='b_citas.php';</script>";
            } else {
                $mensaje_error = "Error al guardar: ".mysqli_error($conexion);
            }
        }
    }
}

/* Catálogo de planes */
$planes = mysqli_query($conexion, "SELECT * FROM bdplanes ORDER BY precio ASC");

$horarios = ['10:00','11:00','12:00','13:00','15:00','16:00','17:00','18:00'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Solicita una cita</title>
    <link rel="stylesheet" href="eu.css"></head>
<body>
<img src="ima/logo.png" class="logo-esquina">

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="citas.php"     class="btn-opcion cerrar">Volver</a>
        <a href="b_citas.php"   class="btn-opcion">Ver citas</a>
        <a href="home.php"      class="btn-opcion cerrar">Inicio</a>
        <a href="inicio.php"    class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<form method="POST" class="form-cita">
    <h1 class="titulo-cita">REGISTRA UNA CITA</h1>

    <?php if ($mensaje_error): ?>
        <div class="alerta alerta-error">⚠️ <?php echo $mensaje_error; ?></div>
    <?php endif; ?>

    <div class="campo-pill">
        <label>Nombre:</label>
        <input type="text" name="nombre_cliente" placeholder="Escribe tu nombre completo" required
               value="<?php echo isset($_POST['nombre_cliente']) ? htmlspecialchars($_POST['nombre_cliente']) : ''; ?>">
    </div>
    <p class="ayuda">📌 Tu nombre debe coincidir con uno ya registrado en el sistema</p>

    <div class="campo-pill">
        <label>Motivo:</label>
        <input type="text" name="motivo" placeholder="Ej: Subir de peso, control mensual..." required
               value="<?php echo isset($_POST['motivo']) ? htmlspecialchars($_POST['motivo']) : ''; ?>">
    </div>

    <div class="fila-plan-duracion">
        <div class="campo-pill">
            <label>Plan:</label>
            <select name="id_plan" required>
                <option value="">Seleccionar plan</option>
                <?php while($p = mysqli_fetch_assoc($planes)) { ?>
                    <option value="<?php echo $p['id_plan']; ?>">
                        <?php echo $p['descripcion']." ($".number_format($p['precio'],2).")"; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="campo-pill">
            <label>Duración:</label>
            <select name="duracion" required>
                <option value="30">30 minutos</option>
                <option value="45">45 minutos</option>
                <option value="60" selected>1 hora</option>
                <option value="90">1 hora 30 min</option>
            </select>
        </div>
    </div>

    <div class="grid-fecha-hora">
        <div class="caja-fecha">
            <h4>📅 FECHA</h4>
            <input type="date" name="fecha" required min="<?php echo date('Y-m-d'); ?>">
        </div>

        <div class="caja-hora">
            <h4>🕐 HORARIOS DISPONIBLES</h4>
            <div class="lista-horas">
                <?php foreach($horarios as $i => $h) { ?>
                    <label>
                        <input type="radio" name="hora" value="<?php echo $h; ?>" <?php if($i==0) echo 'required'; ?>>
                        <span><?php echo date("g:i A", strtotime($h)); ?></span>
                    </label>
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="btn-reservar-wrap">
        <a href="citas.php" class="btn-volver-cita">← Volver</a>
        <button type="submit" name="guardar" class="btn-reservar">Reservar</button>
    </div>
</form>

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
