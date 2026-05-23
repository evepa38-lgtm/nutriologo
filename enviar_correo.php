<?php
/* =====================================================================
   HELPER PARA ENVIAR CORREOS
   ---------------------------------------------------------------------
   Usa la funcion mail() de PHP. Si falla (porque XAMPP no tiene SMTP),
   guarda la notificacion en la tabla bdnotificaciones como respaldo
   para que igual se pueda consultar en el sistema.
   =====================================================================

   PARA QUE FUNCIONE EL CORREO EN XAMPP:
   1. Abrir  C:\xampp\php\php.ini
      Buscar [mail function] y poner:
         SMTP = smtp.gmail.com
         smtp_port = 587
         sendmail_from = tucorreo@gmail.com

   2. Abrir  C:\xampp\sendmail\sendmail.ini
      Y configurar:
         smtp_server=smtp.gmail.com
         smtp_port=587
         auth_username=tucorreo@gmail.com
         auth_password=TU_CONTRASENA_DE_APP_DE_GMAIL

   3. Reiniciar Apache.

   Si NO se configura, el sistema sigue funcionando: las notificaciones
   se guardan en bdnotificaciones y se pueden ver desde el panel.
   ===================================================================== */

function enviarCorreo($conexion, $destinatario, $asunto, $mensaje_html, $tipo = 'general', $id_cita = null) {

    /* Cabeceras para que se envie como HTML */
    $cabeceras  = "MIME-Version: 1.0\r\n";
    $cabeceras .= "Content-type: text/html; charset=UTF-8\r\n";
    $cabeceras .= "From: Sistema Nutri <no-reply@nutri.com>\r\n";

    /* Intento de envio (puede fallar si no hay SMTP configurado) */
    $enviado = @mail($destinatario, $asunto, $mensaje_html, $cabeceras);

    /* Respaldo: guardar en BD para que se pueda ver en el sistema */
    $dest_esc   = mysqli_real_escape_string($conexion, $destinatario);
    $tipo_esc   = mysqli_real_escape_string($conexion, $tipo);
    $asunto_esc = mysqli_real_escape_string($conexion, $asunto);
    $msg_esc    = mysqli_real_escape_string($conexion, $mensaje_html);
    $cita_esc   = $id_cita ? "'".mysqli_real_escape_string($conexion, $id_cita)."'" : "NULL";

    mysqli_query($conexion, "INSERT INTO bdnotificaciones
        (destinatario, tipo, asunto, mensaje, id_cita)
        VALUES ('$dest_esc','$tipo_esc','$asunto_esc','$msg_esc',$cita_esc)");

    return $enviado;
}

/* Plantilla HTML bonita para los correos */
function plantillaCorreo($titulo, $cuerpo_html, $color_acento = '#5d7547') {
    return '
    <div class="estilo-auto-010">
        <div class="correo-encabezado">
            <h1 class="estilo-auto-011">'.$titulo.'</h1>
        </div>
        <div class="estilo-auto-012">
            '.$cuerpo_html.'
        </div>
        <p class="estilo-auto-013">
            Sistema de Nutrición · Este es un correo automático, por favor no responder.
        </p>
    </div>';
}
?>
