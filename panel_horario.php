<?php
include("db.php");

/* Calcular el lunes de la semana que se está viendo */
$hoy = isset($_GET['semana']) ? $_GET['semana'] : date('Y-m-d');
$timestamp = strtotime($hoy);
$dia_semana = date('N', $timestamp); /* 1=lun ... 7=dom */
$lunes = date('Y-m-d', strtotime("-".($dia_semana - 1)." days", $timestamp));
$viernes = date('Y-m-d', strtotime("+4 days", strtotime($lunes)));

/* Navegación entre semanas */
$semana_anterior = date('Y-m-d', strtotime("-7 days", strtotime($lunes)));
$semana_siguiente = date('Y-m-d', strtotime("+7 days", strtotime($lunes)));

/* Obtener todas las citas de esa semana */
$sql = "SELECT c.id_cita, c.fecha, c.hora, c.motivo, c.duracion,
               cl.nombre, cl.id_cliente,
               p.descripcion AS plan_desc,
               h.pendiente, h.proximo, h.cancelada, h.completada
        FROM bdcitas c
        LEFT JOIN dbclientes cl ON c.id_cliente = cl.id_cliente
        LEFT JOIN bdplanes p ON c.id_plan = p.id_plan
        LEFT JOIN bdhistorial_citas h ON c.id_cita = h.id_cita
        WHERE c.fecha BETWEEN '$lunes' AND '$viernes'
        ORDER BY c.fecha ASC, c.hora ASC";
$resultado = mysqli_query($conexion, $sql);

/* Mapear citas por día y hora para fácil acceso */
$citas_mapa = [];
while ($f = mysqli_fetch_assoc($resultado)) {
    $clave = $f['fecha'] . '_' . substr($f['hora'], 0, 5);
    $citas_mapa[$clave] = $f;
}

/* Días y horarios */
$dias = [
    ['Lunes',     date('Y-m-d', strtotime($lunes))],
    ['Martes',    date('Y-m-d', strtotime("+1 day", strtotime($lunes)))],
    ['Miércoles', date('Y-m-d', strtotime("+2 day", strtotime($lunes)))],
    ['Jueves',    date('Y-m-d', strtotime("+3 day", strtotime($lunes)))],
    ['Viernes',   date('Y-m-d', strtotime("+4 day", strtotime($lunes)))],
];
$horarios = ['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00','18:00'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Panel de Control - Horario</title>
    <link rel="stylesheet" href="eu.css"></head>
<body>
<img src="ima/logo.png" class="logo-esquina">

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="citas.php"   class="btn-opcion cerrar">Volver</a>
        <a href="b_citas.php" class="btn-opcion">Lista de citas</a>
        <a href="alta_cita.php" class="btn-opcion">Nueva cita</a>
        <a href="home.php"    class="btn-opcion cerrar">Inicio</a>
        <a href="inicio.php"  class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenedor-panel">

    <a href="citas.php" class="btn-volver-arriba">← Volver</a>

    <div class="estilo-auto-020">
        <div class="titulo-panel">📅 Panel de control - Horario de consultas</div>
    </div>

    <!-- Navegación entre semanas -->
    <div class="nav-semana">
        <a href="?semana=<?php echo $semana_anterior; ?>">← Semana anterior</a>
        <span class="rango">
            <?php echo date('d M', strtotime($lunes)); ?> - <?php echo date('d M Y', strtotime($viernes)); ?>
        </span>
        <a href="?semana=<?php echo $semana_siguiente; ?>">Semana siguiente →</a>
    </div>

    <div class="layout-panel">

        <!-- TABLA DE HORARIOS -->
        <div class="tabla-horario">
            <table>
                <thead>
                    <tr>
                        <th>Horario</th>
                        <?php foreach ($dias as $d) {
                            $resaltar = ($d[1] == date('Y-m-d')) ? "class='dia-actual'" : "";
                            echo "<th $resaltar>{$d[0]}<br><small>".date('d/m', strtotime($d[1]))."</small></th>";
                        } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($horarios as $h) { ?>
                    <tr>
                        <td class="hora-col"><?php echo date('g:i A', strtotime($h)); ?></td>
                        <?php foreach ($dias as $d) {
                            $clave = $d[1] . '_' . $h;
                            if (isset($citas_mapa[$clave])) {
                                $cita = $citas_mapa[$clave];
                                $clase = "reservado";
                                $texto = "Reservado";
                                if ($cita['pendiente']) { $clase .= " pendiente"; $texto = "En espera"; }
                                else if ($cita['completada']) $clase .= " completada";
                                else if ($cita['cancelada'])  $clase .= " cancelada";
                                echo "<td class='$clase' onclick='mostrarDetalle(".json_encode($cita).")'>$texto</td>";
                            } else {
                                echo "<td class='vacio'></td>";
                            }
                        } ?>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

            <div class="leyenda">
                <div class="leyenda-item"><span class="leyenda-color estilo-auto-021"></span> En espera</div>
                <div class="leyenda-item"><span class="leyenda-color estilo-auto-022"></span> Próxima</div>
                <div class="leyenda-item"><span class="leyenda-color estilo-auto-023"></span> Completada</div>
                <div class="leyenda-item"><span class="leyenda-color estilo-auto-024"></span> Cancelada</div>
                <div class="leyenda-item"><span class="leyenda-color estilo-auto-025"></span> Disponible</div>
            </div>
        </div>

        <!-- SIDEBAR INFO -->
        <div class="sidebar-info">
            <div class="avatar-circulo">👤</div>

            <div id="detalleCita">
                <div class="sin-cita">
                    👈 Pícale a un horario reservado para ver los detalles de la cita
                </div>
            </div>
        </div>

    </div>

</div>

<script>
function toggleMenu() {
    var menu = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}

function mostrarDetalle(cita) {
    var estado = "Próxima";
    var colorEstado = "#5d7547";
    if (cita.pendiente == 1) { estado = "⏳ En espera"; colorEstado = "#d97a2c"; }
    else if (cita.completada == 1) { estado = "Completada"; colorEstado = "#4a7a4f"; }
    else if (cita.cancelada == 1)  { estado = "Cancelada"; colorEstado = "#b85959"; }

    /* formatear hora */
    var hora = cita.hora.substring(0,5);
    var partes = hora.split(':');
    var h = parseInt(partes[0]);
    var ampm = h >= 12 ? 'PM' : 'AM';
    var h12 = h > 12 ? h - 12 : (h == 0 ? 12 : h);
    var horaTxt = h12 + ':' + partes[1] + ' ' + ampm;

    /* Botones según estado */
    var botones = '';
    if (cita.pendiente == 1) {
        botones = `
            <div class="estilo-auto-026">
                Esta cita está pendiente de tu aprobación
            </div>
            <a href="solicitudes.php?aprobar=${cita.id_cita}"
               class="btn-accion-panel estilo-auto-022"
               onclick="return confirm('¿Aprobar la cita de ${cita.nombre}?');">
               ✓ Aceptar cita
            </a>
            <a href="solicitudes.php?rechazar=${cita.id_cita}"
               class="btn-accion-panel btn-cancel"
               onclick="return confirm('¿Rechazar la cita de ${cita.nombre}?');">
               ✗ Rechazar
            </a>
            <a href="mod_cita.php?id=${cita.id_cita}" class="btn-accion-panel btn-mod">
               ✂ Acortar / Modificar
            </a>
        `;
    } else {
        botones = `
            <a href="ver_cita.php?id=${cita.id_cita}" class="btn-accion-panel">Ver Detalle</a>
            <a href="mod_cita.php?id=${cita.id_cita}" class="btn-accion-panel btn-mod">Modificar</a>
            <a href="historial_citas.php?cancelar=${cita.id_cita}" class="btn-accion-panel btn-cancel"
               onclick="return confirm('¿Cancelar la cita de ${cita.nombre}?');">Cancelar</a>
        `;
    }

    var html = `
        <div class="info-cita-detalle">
            <p><strong>Paciente:</strong><br>${cita.nombre}</p>
            <p><strong>Fecha:</strong> ${cita.fecha}</p>
            <p><strong>Horario:</strong> ${horaTxt}</p>
            <p><strong>Duración:</strong> ${cita.duracion} min</p>
            <p><strong>Motivo:</strong><br>${cita.motivo}</p>
            <p><strong>Plan:</strong><br>${cita.plan_desc || '-'}</p>
            <p><strong>Estado:</strong> <span class="estado-texto estado-${estado.toLowerCase()}">${estado}</span></p>
        </div>
        <div class="botones-acciones">
            ${botones}
        </div>
    `;
    document.getElementById('detalleCita').innerHTML = html;
}
</script>

</body>
</html>
