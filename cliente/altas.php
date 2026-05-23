<?php
include("db.php");

$mensaje_error = "";

if ($_POST) {
    $nombre           = trim($_POST['nombre']);
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $celular          = trim($_POST['celular']);
    $correo           = trim($_POST['correo']);
    $edad             = $_POST['edad'];
    $sexo             = $_POST['sexo'];
    $nacionalidad     = $_POST['nacionalidad'];
    $ocupacion        = $_POST['ocupacion'];
    $religion         = $_POST['religion'];

    /* ===== VALIDACIONES =====
       LÓGICA:
       - Si el nombre se repite PERO con celular diferente → SÍ permite (son personas distintas)
       - Si el nombre se repite Y el celular también → NO permite (es la misma persona)
       - Si solo el celular se repite → NO permite (el celular es identificador único)
    */
    $errores = [];

    $nombre_esc  = mysqli_real_escape_string($conexion, $nombre);
    $celular_esc = mysqli_real_escape_string($conexion, $celular);
    $correo_esc  = mysqli_real_escape_string($conexion, $correo);

    /* Validación 1: ¿Existe el MISMO nombre + MISMO celular? → Es la misma persona, bloquear */
    if (!empty($celular)) {
        $check_mismo = mysqli_query($conexion, "SELECT id_cliente FROM dbclientes 
                                                 WHERE LOWER(TRIM(nombre)) = LOWER(TRIM('$nombre_esc')) 
                                                 AND TRIM(celular) = TRIM('$celular_esc') LIMIT 1");
        if (mysqli_num_rows($check_mismo) > 0) {
            $errores[] = "Este usuario ya está registrado (mismo nombre y mismo celular). No se puede duplicar.";
        }
    } else {
        /* Si no puso celular, validar al menos que el nombre no se repita */
        $check_nombre = mysqli_query($conexion, "SELECT id_cliente FROM dbclientes WHERE LOWER(TRIM(nombre)) = LOWER(TRIM('$nombre_esc')) LIMIT 1");
        if (mysqli_num_rows($check_nombre) > 0) {
            $errores[] = "Ya existe un usuario con el nombre \"$nombre\". Para diferenciarlo, debes ingresar un número de celular.";
        }
    }

    /* Validación 2: El celular SIEMPRE debe ser único (sin importar el nombre) */
    if (!empty($celular) && empty($errores)) {
        $check_cel = mysqli_query($conexion, "SELECT id_cliente, nombre FROM dbclientes WHERE TRIM(celular) = TRIM('$celular_esc') LIMIT 1");
        if (mysqli_num_rows($check_cel) > 0) {
            $existente = mysqli_fetch_assoc($check_cel);
            /* Si el nombre es diferente pero el celular ya existe → bloquear */
            if (strtolower(trim($existente['nombre'])) != strtolower(trim($nombre))) {
                $errores[] = "El celular \"$celular\" ya está registrado a nombre de \"".$existente['nombre']."\". Cada celular debe pertenecer a un solo usuario.";
            }
        }
    }

    /* Validación 3: Correo único (si lo ingresó) */
    if (!empty($correo) && empty($errores)) {
        $check_correo = mysqli_query($conexion, "SELECT id_cliente FROM dbclientes WHERE LOWER(TRIM(correo)) = LOWER(TRIM('$correo_esc')) LIMIT 1");
        if (mysqli_num_rows($check_correo) > 0) {
            $errores[] = "Ya existe un usuario registrado con el correo \"$correo\".";
        }
    }

    /* Si no hay errores, insertar */
    if (empty($errores)) {
        $sql = "INSERT INTO dbclientes 
                (nombre, fecha_nacimiento, celular, correo, edad, sexo, nacionalidad, ocupacion, religion)
                VALUES 
                ('$nombre_esc','$fecha_nacimiento','$celular','$correo','$edad','$sexo','$nacionalidad','$ocupacion','$religion')";

        if (mysqli_query($conexion, $sql)) {
            echo "<script>
                    alert('✅ ¡Registro exitoso!\\n\\nYa puedes iniciar el proceso para solicitar tu cita.');
                    window.location='alta_cita.php';
                  </script>";
            exit();
        } else {
            $mensaje_error = "Error al registrar: " . mysqli_error($conexion);
        }
    } else {
        $mensaje_error = implode("<br>", $errores);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Altas</title>
    <link rel="stylesheet" href="eu.css"></head>
<body>
<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="home.php" class="btn-opcion cerrar">Inicio</a>
        <a href="altas.php" class="btn-opcion">Usuario nuevo</a>
    </div>
</div>
<img src="ima/logoh.png" class="logo-esquina">
<div class="contenido-altas">
    <div class="contenedor-flex">
        <form method="POST" class="form-ficha">
            <h1 class="titulo-form">ALTAS</h1>

            <?php if ($mensaje_error): ?>
                <div class="alerta alerta-error">
                    ⚠️ <?php echo $mensaje_error; ?>
                </div>
            <?php endif; ?>

            <div class="fila">
                <label>Nombre</label>
                <input type="text" name="nombre" required
                       value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>">
            </div>
            <div class="fila">
                <label>Fecha de nacimiento</label>
                <input type="date" name="fecha_nacimiento"
                       value="<?php echo isset($_POST['fecha_nacimiento']) ? htmlspecialchars($_POST['fecha_nacimiento']) : ''; ?>">
            </div>
            <div class="fila">
                <label>Celular</label>
                <input type="text" name="celular" maxlength="15"
                       pattern="[0-9]+"
                       title="Solo números"
                       value="<?php echo isset($_POST['celular']) ? htmlspecialchars($_POST['celular']) : ''; ?>">
            </div>
            <div class="fila">
                <label>Correo</label>
                <input type="email" name="correo"
                       value="<?php echo isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : ''; ?>">
            </div>
            <div class="fila">
                <label>Edad</label>
                <input type="number" name="edad" min="1" max="120"
                       value="<?php echo isset($_POST['edad']) ? htmlspecialchars($_POST['edad']) : ''; ?>">
            </div>
            <div class="fila">
                <label>Sexo</label>
                <select name="sexo">
                    <option>Masculino</option>
                    <option>Femenino</option>
                </select>
            </div>
            <div class="fila">
                <label>Nacionalidad</label>
                <input type="text" name="nacionalidad"
                       value="<?php echo isset($_POST['nacionalidad']) ? htmlspecialchars($_POST['nacionalidad']) : ''; ?>">
            </div>
            <div class="fila">
                <label>Ocupación</label>
                <input type="text" name="ocupacion"
                       value="<?php echo isset($_POST['ocupacion']) ? htmlspecialchars($_POST['ocupacion']) : ''; ?>">
            </div>
            <div class="fila">
                <label>Religión</label>
                <input type="text" name="religion"
                       value="<?php echo isset($_POST['religion']) ? htmlspecialchars($_POST['religion']) : ''; ?>">
            </div>
            <div class="fila-boton">
                <input type="submit" value="Guardar">
            </div>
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
