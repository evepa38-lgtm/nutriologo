<!DOCTYPE html>
<html>
    <head>
        <link href="eu.css" rel="stylesheet" type="text/css">
        <meta charset="utf-8">
        <title> Iniciar sesión </title>
        <script src="validar.js"> </script>
    </head>
<body>
    <form action="validar.php" method="post">
    <img src="ima/logou.png" class="imagen_logou"/>
    <p class="subtitulo-login">Sistema de Nutrición</p>
    <label for="user"> Usuario: </label>
    <input type="text" id="user" name="usuario" placeholder="Escribe tu usuario" required/> <br>
    <label for="contra"> Contraseña: </label>
    <input type="password" id="contra" name="password" placeholder="Ingresa tu contraseña" required/> <br>
    <input type="submit" value="Iniciar sesión"/>
    </form>
</body>
</html>