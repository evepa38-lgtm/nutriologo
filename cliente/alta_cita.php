<?php
require_once("db.php");
require_once("../enviar_correo.php");

$mensaje_error = "";
$mensaje_ok    = "";

/* GUARDAR SOLICITUD DE CITA */
if (isset($_POST['guardar'])) {

    $nombre_ingresado = trim($_POST['nombre_cliente']);
    $id_plan          = $_POST['id_plan'];
    $motivo           = $_POST['motivo'];
    $fecha            = $_POST['fecha'];
    $hora             = $_POST['hora'];
    $duracion         = $_POST['duracion'];

    /* Validar que el cliente esté en la BD */
    $nombre_esc = mysqli_real_escape_string($conexion, $nombre_ingresado);
    $busca = mysqli_query($conexion, "SELECT id_cliente, correo FROM dbclientes WHERE LOWER(nombre) = LOWER('$nombre_esc') LIMIT 1");

    if (mysqli_num_rows($busca) == 0) {
        $mensaje_error = "El cliente \"$nombre_ingresado\" no está registrado. Primero debes darte de alta en la sección de Regístrate.";
    } else {
        $cliente = mysqli_fetch_assoc($busca);
        $id_cliente = $cliente['id_cliente'];
        $correo_cliente = $cliente['correo'];

        /* Validar que no haya otra cita CONFIRMADA a la misma hora. */
        $check = mysqli_query($conexion, "SELECT c.id_cita FROM bdcitas c
                                          INNER JOIN bdhistorial_citas h ON c.id_cita = h.id_cita
                                          WHERE c.fecha='$fecha' AND c.hora='$hora'
                                          AND h.pendiente=0 AND h.cancelada=0");
        if (mysqli_num_rows($check) > 0) {
            $mensaje_error = "Ya hay una cita confirmada en esa fecha y hora. Elige otro horario.";
        } else {

            /* ===== DETECTAR SI ES PRIMERA VEZ ===== */
            /* Es primera vez si NUNCA ha tenido citas Y no tiene gustos/antecedentes registrados */
            $q_citas_prev = mysqli_query($conexion, "SELECT id_cita FROM bdcitas WHERE id_cliente='$id_cliente' LIMIT 1");
            $tiene_citas_previas = mysqli_num_rows($q_citas_prev) > 0;

            $q_gustos = mysqli_query($conexion, "SELECT id_dis_gustos FROM bddis_gustos WHERE id_cliente='$id_cliente' LIMIT 1");
            $tiene_gustos = mysqli_num_rows($q_gustos) > 0;

            $q_ant = mysqli_query($conexion, "SELECT id_antecedentes FROM bdantecedentes WHERE id_cliente='$id_cliente' LIMIT 1");
            $tiene_antecedentes = mysqli_num_rows($q_ant) > 0;

            $es_primera_vez = !$tiene_citas_previas && !$tiene_gustos && !$tiene_antecedentes;

            if ($es_primera_vez) {
                /* Redirigir al WIZARD pasando los datos de la cita por sesión */
                session_start();
                $_SESSION['cita_pendiente'] = [
                    'id_cliente' => $id_cliente,
                    'nombre'     => $nombre_ingresado,
                    'correo'     => $correo_cliente,
                    'id_plan'    => $id_plan,
                    'motivo'     => $motivo,
                    'fecha'      => $fecha,
                    'hora'       => $hora,
                    'duracion'   => $duracion
                ];
                header("Location: wizard_cita.php");
                exit();
            }

            /* Si NO es primera vez, guardar directo la cita */
            $id_cita = "C".rand(100,999);
            $sql = "INSERT INTO bdcitas (id_cita, id_cliente, id_plan, motivo, fecha, hora, duracion, id_tipo_cita)
                    VALUES ('$id_cita','$id_cliente','$id_plan','$motivo','$fecha','$hora','$duracion','')";

            if (mysqli_query($conexion, $sql)) {
                $id_hc = "HC".rand(100,999);
                mysqli_query($conexion, "INSERT INTO bdhistorial_citas (id_historialc, id_cita, pendiente, proximo, cancelada, completada)
                                         VALUES ('$id_hc','$id_cita',1,0,0,0)");

                $msg_nutri = plantillaCorreo("Nueva solicitud de cita",
                    "<p><strong>$nombre_ingresado</strong> ha solicitado una cita.</p>
                     <p><strong>Fecha:</strong> $fecha<br>
                        <strong>Hora:</strong> $hora<br>
                        <strong>Motivo:</strong> $motivo</p>
                     <p>Ingresa al sistema para aprobar o rechazar la solicitud.</p>",
                    "#d97a2c");
                enviarCorreo($conexion, "admin", "Nueva solicitud de cita - $nombre_ingresado",
                             $msg_nutri, "solicitud", $id_cita);

                echo "<script>
                        alert('✅ Tu solicitud fue enviada correctamente.\\n\\n💳 Para confirmar tu cita, realiza el pago del anticipo.\\n\\nUna vez confirmado el pago, el nutriólogo aprobará tu cita y recibirás un correo de confirmación.');
                        window.location='home.php';
                      </script>";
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
    <title>Solicita tu cita</title>
    <link rel="stylesheet" href="eu.css"></head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="home.php"     class="btn-opcion cerrar">Volver</a>
        <a href="alta_cita.php"   class="btn-opcion">Solicitar cita</a>
    </div>
</div>

<form method="POST" class="form-cita">
    <h1 class="titulo-cita">SOLICITA TU CITA</h1>

    <?php if ($mensaje_error): ?>
        <div class="alerta alerta-error">⚠️ <?php echo $mensaje_error; ?></div>
    <?php endif; ?>

    <div class="estilo-auto-001">
        ℹ️ Tu solicitud será enviada al nutriólogo. Para confirmar tu cita, deberás realizar el pago del anticipo.
        Recibirás un correo cuando sea aprobada.
    </div>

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
        <a href="home.php" class="btn-volver-cita">← Volver</a>
        <button type="submit" name="guardar" class="btn-reservar">Enviar solicitud</button>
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
