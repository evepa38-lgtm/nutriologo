<?php
session_start();
require_once("db.php");
require_once("../enviar_correo.php");

/* Verificar que haya una cita pendiente en sesión */
if (!isset($_SESSION['cita_pendiente'])) {
    header("Location: alta_cita.php");
    exit();
}

$datos_cita = $_SESSION['cita_pendiente'];
$paso_actual = isset($_GET['paso']) ? (int)$_GET['paso'] : 1;
if ($paso_actual < 1 || $paso_actual > 3) $paso_actual = 1;

/* ======================================================
   GUARDAR PASO 2 (Gustos y disgustos)
   ====================================================== */
if (isset($_POST['guardar_gustos'])) {
    $id_cliente = $datos_cita['id_cliente'];
    $id_dg      = 'DG' . rand(1000, 9999);
    $gustos     = mysqli_real_escape_string($conexion, $_POST['gustos'] ?? '');
    $disgustos  = mysqli_real_escape_string($conexion, $_POST['disgustos'] ?? '');
    $solicit    = mysqli_real_escape_string($conexion, $_POST['solicitudes'] ?? '');

    mysqli_query($conexion, "INSERT INTO bddis_gustos (id_dis_gustos, id_cliente, gustos, disgustos, solicitudes)
                             VALUES ('$id_dg','$id_cliente','$gustos','$disgustos','$solicit')");

    header("Location: wizard_cita.php?paso=3");
    exit();
}

/* ======================================================
   GUARDAR PASO 3 (Antecedentes) + INSERTAR LA CITA
   ====================================================== */
if (isset($_POST['guardar_antecedentes'])) {

    function generarID($prefijo) {
        return $prefijo . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
    }

    $id_cliente       = $datos_cita['id_cliente'];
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

    $id_antecedentes = generarID("A");
    $id_malestares   = generarID("M");

    mysqli_query($conexion, "SET FOREIGN_KEY_CHECKS=0");

    /* Insertar antecedentes */
    mysqli_query($conexion, "INSERT INTO bdantecedentes 
        (id_antecedentes, id_cliente, heredofamiliares, per_patologicas, no_patologicas, medicamentos, suplementos, id_malestares)
        VALUES 
        ('$id_antecedentes','$id_cliente','$heredofamiliares','$per_patologicas','$no_patologicas','$medicamentos','$suplementos','$id_malestares')");

    /* Insertar malestares */
    mysqli_query($conexion, "INSERT INTO bdcatalogo_malestares 
        (id_malestares, fatiga, mareos, alteraciones_digestivas, dolor_articular, caida_cabello, ansiedad, somnolencia, otros)
        VALUES 
        ('$id_malestares', $fatiga, $mareos, $alteraciones_digestivas, $dolor_articular, $caida_cabello, $ansiedad, $somnolencia, '$otros')");

    /* ===== AHORA SÍ, INSERTAR LA CITA PENDIENTE ===== */
    $id_cita    = "C".rand(100,999);
    $id_plan    = $datos_cita['id_plan'];
    $motivo     = mysqli_real_escape_string($conexion, $datos_cita['motivo']);
    $fecha      = $datos_cita['fecha'];
    $hora       = $datos_cita['hora'];
    $duracion   = $datos_cita['duracion'];
    $nombre     = $datos_cita['nombre'];
    $correo_cli = $datos_cita['correo'];

    mysqli_query($conexion, "INSERT INTO bdcitas (id_cita, id_cliente, id_plan, motivo, fecha, hora, duracion, id_tipo_cita)
                             VALUES ('$id_cita','$id_cliente','$id_plan','$motivo','$fecha','$hora','$duracion','')");

    $id_hc = "HC".rand(100,999);
    mysqli_query($conexion, "INSERT INTO bdhistorial_citas (id_historialc, id_cita, pendiente, proximo, cancelada, completada)
                             VALUES ('$id_hc','$id_cita',1,0,0,0)");

    mysqli_query($conexion, "SET FOREIGN_KEY_CHECKS=1");

    /* Avisar al nutriólogo */
    $msg_nutri = plantillaCorreo("Nueva solicitud de cita (PRIMERA VEZ)",
        "<p><strong>$nombre</strong> ha solicitado su PRIMERA cita y ya completó:</p>
         <ul>
            <li>✅ Gustos y disgustos alimentarios</li>
            <li>✅ Antecedentes médicos</li>
         </ul>
         <p><strong>Fecha:</strong> $fecha<br>
            <strong>Hora:</strong> $hora<br>
            <strong>Motivo:</strong> ".$datos_cita['motivo']."</p>
         <p>Ingresa al sistema para aprobar o rechazar la solicitud.</p>",
        "#d97a2c");
    enviarCorreo($conexion, "admin", "Nueva solicitud de cita (primera vez) - $nombre",
                 $msg_nutri, "solicitud", $id_cita);

    /* Limpiar sesión */
    unset($_SESSION['cita_pendiente']);

    echo "<script>
            alert('🎉 ¡Solicitud completada con éxito!\\n\\n✅ Tus datos fueron registrados.\\n💳 Para confirmar tu cita, realiza el pago del anticipo.\\n\\nUna vez confirmado el pago, el nutriólogo aprobará tu cita y recibirás un correo de confirmación.');
            window.location='home.php';
          </script>";
    exit();
}

/* Si se cancela el wizard */
if (isset($_GET['cancelar'])) {
    unset($_SESSION['cita_pendiente']);
    header("Location: home.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Completa tu registro</title>
    <link rel="stylesheet" href="eu.css"></head>
<body>

<div class="wizard-container">

    <!-- === Cabecera con pasos === -->
    <div class="wizard-header">
        <h1>📋 Completa tu registro</h1>
        <p class="subtitulo">Para brindarte una mejor atención necesitamos algunos datos adicionales</p>

        <div class="bienvenida">
            👋 Hola <strong><?php echo htmlspecialchars($datos_cita['nombre']); ?></strong>,
            como es tu primera vez completa estos pasos para enviar tu solicitud.
        </div>

        <div class="barra-pasos">
            <div class="paso-item <?php echo $paso_actual == 1 ? 'activo' : ($paso_actual > 1 ? 'completado' : ''); ?>">
                <div class="paso-circulo"><span>1</span></div>
                <div class="paso-label">Datos de cita</div>
            </div>
            <div class="paso-item <?php echo $paso_actual == 2 ? 'activo' : ($paso_actual > 2 ? 'completado' : ''); ?>">
                <div class="paso-circulo"><span>2</span></div>
                <div class="paso-label">Gustos y disgustos</div>
            </div>
            <div class="paso-item <?php echo $paso_actual == 3 ? 'activo' : ''; ?>">
                <div class="paso-circulo"><span>3</span></div>
                <div class="paso-label">Antecedentes</div>
            </div>
        </div>
    </div>

    <!-- === Cuerpo === -->
    <div class="wizard-body">

    <?php if ($paso_actual == 1): ?>
        <!-- ============ PASO 1: RESUMEN DE LA CITA ============ -->
        <h2 class="titulo-paso">
            <span class="icono-paso">📅</span>
            Resumen de tu cita
        </h2>
        <p class="descripcion-paso">Revisa los datos de la cita que solicitaste. Si todo está correcto, continúa al siguiente paso.</p>

        <?php
        $plan_q = mysqli_query($conexion, "SELECT descripcion, precio FROM bdplanes WHERE id_plan='".$datos_cita['id_plan']."'");
        $plan_data = mysqli_fetch_assoc($plan_q);
        ?>

        <div class="resumen-cita">
            <div class="titulo-resumen">📝 Datos de la cita</div>
            <div class="dato">
                <strong>Paciente:</strong>
                <span class="valor"><?php echo htmlspecialchars($datos_cita['nombre']); ?></span>
            </div>
            <div class="dato">
                <strong>📅 Fecha:</strong>
                <span class="valor"><?php echo date('d/m/Y', strtotime($datos_cita['fecha'])); ?></span>
            </div>
            <div class="dato">
                <strong>🕐 Hora:</strong>
                <span class="valor"><?php echo date('g:i A', strtotime($datos_cita['hora'])); ?></span>
            </div>
            <div class="dato">
                <strong>⏱️ Duración:</strong>
                <span class="valor"><?php echo $datos_cita['duracion']; ?> minutos</span>
            </div>
            <div class="dato">
                <strong>💚 Plan:</strong>
                <span class="valor"><?php echo htmlspecialchars($plan_data['descripcion'] ?? '—'); ?>
                    <?php if (!empty($plan_data['precio'])): ?>
                        <em class="estilo-auto-003">($<?php echo number_format($plan_data['precio'],2); ?>)</em>
                    <?php endif; ?>
                </span>
            </div>
            <div class="dato">
                <strong>📋 Motivo:</strong>
                <span class="valor"><?php echo htmlspecialchars($datos_cita['motivo']); ?></span>
            </div>
        </div>

        <div class="aviso-primera-vez">
            <strong>ℹ️ ¿Por qué pedimos más datos?</strong><br>
            Como es tu primera consulta, necesitamos conocer tus <strong>preferencias alimentarias</strong>
            y tus <strong>antecedentes médicos</strong> para que el nutriólogo pueda preparar un plan
            adecuado para ti. Solo te lo pediremos esta vez.
        </div>

        <div class="botones-wizard">
            <a href="wizard_cita.php?cancelar=1" class="btn-wizard btn-cancelar-w"
               onclick="return confirm('¿Cancelar la solicitud? Tendrás que empezar de nuevo.');">
                ✕ Cancelar
            </a>
            <a href="wizard_cita.php?paso=2" class="btn-wizard btn-continuar">
                Continuar →
            </a>
        </div>

    <?php elseif ($paso_actual == 2): ?>
        <!-- ============ PASO 2: GUSTOS Y DISGUSTOS ============ -->
        <h2 class="titulo-paso">
            <span class="icono-paso">🍽️</span>
            Gustos y disgustos
        </h2>
        <p class="descripcion-paso">Cuéntanos sobre tus preferencias alimentarias. Esto nos ayuda a personalizar tu plan.</p>

        <form method="POST">
            <div class="campo">
                <label>🥗 Gustos alimentarios</label>
                <textarea name="gustos" rows="3" placeholder="Ejemplo: Frutas, pollo, ensaladas, pasta, mariscos..."></textarea>
                <div class="ayuda">Escribe los alimentos que más disfrutas.</div>
            </div>

            <div class="campo">
                <label>🚫 Disgustos / Intolerancias</label>
                <textarea name="disgustos" rows="3" placeholder="Ejemplo: Brócoli, alimentos picantes, lácteos (intolerancia)..."></textarea>
                <div class="ayuda">Alimentos que evitas por sabor, textura o intolerancia.</div>
            </div>

            <div class="campo">
                <label>📌 Solicitudes especiales</label>
                <textarea name="solicitudes" rows="3" placeholder="Ejemplo: Soy vegetariano, no como cerdo por religión, quiero incluir más proteína..."></textarea>
                <div class="ayuda">Restricciones religiosas, preferencias dietéticas u otros comentarios.</div>
            </div>

            <div class="botones-wizard">
                <a href="wizard_cita.php?paso=1" class="btn-wizard btn-cancelar-w">
                    ← Atrás
                </a>
                <button type="submit" name="guardar_gustos" class="btn-wizard btn-continuar">
                    Continuar →
                </button>
            </div>
        </form>

    <?php elseif ($paso_actual == 3): ?>
        <!-- ============ PASO 3: ANTECEDENTES ============ -->
        <h2 class="titulo-paso">
            <span class="icono-paso">🩺</span>
            Antecedentes médicos
        </h2>
        <p class="descripcion-paso">Información sobre tu historial médico para una atención más completa. Todos los campos son opcionales.</p>

        <form method="POST">
            <div class="campo">
                <label>👨‍👩‍👧 Antecedentes heredofamiliares</label>
                <textarea name="heredofamiliares" rows="2" placeholder="Ejemplo: Diabetes en mi padre, hipertensión en mi abuela..."></textarea>
                <div class="ayuda">Enfermedades en tu familia directa.</div>
            </div>

            <div class="campo">
                <label>🏥 Personales patológicas</label>
                <textarea name="per_patologicas" rows="2" placeholder="Ejemplo: Diabetes tipo 2, asma..."></textarea>
                <div class="ayuda">Enfermedades que tú padeces actualmente.</div>
            </div>

            <div class="campo">
                <label>🌿 No patológicas</label>
                <textarea name="no_patologicas" rows="2" placeholder="Ejemplo: Fumo 5 cigarrillos al día, ejercicio 3 veces por semana..."></textarea>
                <div class="ayuda">Hábitos: ejercicio, sueño, tabaquismo, alcohol, etc.</div>
            </div>

            <div class="campo">
                <label>💊 Medicamentos actuales</label>
                <textarea name="medicamentos" rows="2" placeholder="Ejemplo: Metformina 500mg, omeprazol..."></textarea>
            </div>

            <div class="campo">
                <label>🌱 Suplementos</label>
                <textarea name="suplementos" rows="2" placeholder="Ejemplo: Multivitamínico, omega 3, proteína..."></textarea>
            </div>

            <div class="campo">
                <label>⚡ Malestares frecuentes</label>
                <div class="ayuda estilo-auto-004">Marca los que apliquen:</div>
                <div class="grid-malestares">
                    <label class="check-card"><input type="checkbox" name="fatiga" value="1"> Fatiga</label>
                    <label class="check-card"><input type="checkbox" name="mareos" value="1"> Mareos</label>
                    <label class="check-card"><input type="checkbox" name="alteraciones_digestivas" value="1"> Alteraciones digestivas</label>
                    <label class="check-card"><input type="checkbox" name="dolor_articular" value="1"> Dolor articular</label>
                    <label class="check-card"><input type="checkbox" name="caida_cabello" value="1"> Caída de cabello</label>
                    <label class="check-card"><input type="checkbox" name="ansiedad" value="1"> Ansiedad</label>
                    <label class="check-card"><input type="checkbox" name="somnolencia" value="1"> Somnolencia</label>
                </div>
            </div>

            <div class="campo">
                <label>📝 Otros malestares</label>
                <input type="text" name="otros" placeholder="Otros síntomas que quieras mencionar...">
            </div>

            <div class="botones-wizard">
                <a href="wizard_cita.php?paso=2" class="btn-wizard btn-cancelar-w">
                    ← Atrás
                </a>
                <button type="submit" name="guardar_antecedentes" class="btn-wizard btn-finalizar">
                    ✓ Finalizar y enviar solicitud
                </button>
            </div>
        </form>

    <?php endif; ?>

    </div>
</div>

<script>
/* Marca visual cuando se selecciona checkbox de malestares */
document.querySelectorAll('.check-card input[type="checkbox"]').forEach(function(cb) {
    cb.addEventListener('change', function() {
        this.parentElement.classList.toggle('activo', this.checked);
    });
});
</script>
</body>
</html>
