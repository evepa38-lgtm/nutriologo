<?php
include("db.php");

/* Contar solicitudes pendientes */
$q_pend = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM bdhistorial_citas WHERE pendiente=1");
$row_pend = mysqli_fetch_assoc($q_pend);
$total_pendientes = $row_pend['total'];

/* Obtener detalle (hasta 5 más recientes) para el desplegable */
$q_detalle = mysqli_query($conexion, "SELECT c.id_cita, c.fecha, c.hora, c.motivo, cl.nombre
                                      FROM bdcitas c
                                      INNER JOIN bdhistorial_citas h ON c.id_cita = h.id_cita
                                      LEFT JOIN dbclientes cl ON c.id_cliente = cl.id_cliente
                                      WHERE h.pendiente = 1
                                      ORDER BY c.fecha ASC, c.hora ASC
                                      LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <link href="eu.css" rel="stylesheet" type="text/css">
    <meta charset="utf-8">
    <title> Bienvenidosss </title></head>
<body>

<!-- ===== CAMPANITA DE NOTIFICACIONES ===== -->
<div class="campana-wrap">
    <button class="campana-btn <?php echo $total_pendientes > 0 ? 'con-pendientes' : ''; ?>"
            onclick="togglePanelNoti(event)">
        🔔
        <?php if ($total_pendientes > 0): ?>
            <span class="badge-noti"><?php echo $total_pendientes; ?></span>
        <?php endif; ?>
    </button>

    <div class="panel-noti" id="panelNoti">
        <div class="panel-noti-header">
            <span>🔔 Notificaciones</span>
            <span class="estilo-auto-014">
                <?php echo $total_pendientes; ?> pendiente<?php echo $total_pendientes != 1 ? 's' : ''; ?>
            </span>
        </div>
        <div class="panel-noti-lista">
            <?php if ($total_pendientes == 0): ?>
                <div class="panel-noti-vacio">
                    😊<br>No tienes solicitudes pendientes
                </div>
            <?php else: ?>
                <?php while($n = mysqli_fetch_assoc($q_detalle)): ?>
                    <a href="solicitudes.php" class="item-noti">
                        <div class="nombre-noti">
                            <span class="tag-mini">EN ESPERA</span>
                            <?php echo htmlspecialchars($n['nombre']); ?>
                        </div>
                        <div class="info-noti">
                            📅 <?php echo date('d/m/Y', strtotime($n['fecha'])); ?>
                            · 🕐 <?php echo date('g:i A', strtotime($n['hora'])); ?>
                            <br><?php echo htmlspecialchars(mb_strimwidth($n['motivo'], 0, 45, '…')); ?>
                        </div>
                    </a>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
        <?php if ($total_pendientes > 0): ?>
        <div class="panel-noti-footer">
            <a href="solicitudes.php">Ver todas las solicitudes →</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="main-container">
    <img src="ima/logoh.png" class="imagen_logo"/>
    <h1>¡Bienvenido al Sistema!</h1>
    <p>Has iniciado sesión correctamente.</p>

    <!-- BANNER DE AVISO SI HAY PENDIENTES -->
    <?php if ($total_pendientes > 0): ?>
    <div class="banner-aviso">
        <div class="texto-banner">
            ⏳ Tienes <strong><?php echo $total_pendientes; ?></strong>
            solicitud<?php echo $total_pendientes != 1 ? 'es' : ''; ?>
            de cita en espera de tu aprobación
        </div>
        <a href="solicitudes.php" class="btn-banner">Ver ahora →</a>
    </div>
    <?php endif; ?>

    <div class="tarjetas">
        <div class="card" onclick="irClientes()">
            👤 Clientes
        </div>
        <div class="card" onclick="irCitas()">
            Citas y Horarios
        </div>
        <div class="card" onclick="irEvaluaciones()">
            Evaluaciones
        </div>
    </div>
    <br><br>
    <a href="inicio.php" class="btn-opcion1">Cerrar sesión</a>
</div>

<script>
function irClientes()     { window.location.href = "clientes.php"; }
function irCitas()        { window.location.href = "citas.php"; }
function irEvaluaciones() { window.location.href = "evaluaciones.php"; }

function togglePanelNoti(e) {
    e.stopPropagation();
    document.getElementById('panelNoti').classList.toggle('activo');
}

/* Cerrar al hacer click fuera */
document.addEventListener('click', function(e) {
    var panel = document.getElementById('panelNoti');
    var campana = document.querySelector('.campana-wrap');
    if (panel.classList.contains('activo') && !campana.contains(e.target)) {
        panel.classList.remove('activo');
    }
});
</script>
</body>
</html>
