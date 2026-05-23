<?php
include("db.php");
if ($_POST) {
    $nombre = $_POST['nombre'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $celular = $_POST['celular'];
    $correo = $_POST['correo'];
    $edad = $_POST['edad'];
    $sexo = $_POST['sexo'];
    $nacionalidad = $_POST['nacionalidad'];
    $ocupacion = $_POST['ocupacion'];
    $religion = $_POST['religion'];
    $sql = "INSERT INTO dbclientes 
(nombre, fecha_nacimiento, celular, correo, edad, sexo, nacionalidad, ocupacion, religion)
VALUES 
('$nombre','$fecha_nacimiento','$celular','$correo','$edad','$sexo','$nacionalidad','$ocupacion','$religion')";
    mysqli_query($conexion, $sql);
    echo "<script>alert('Cliente registrado correctamente');</script>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Altas</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>
<img src="ima/logo.png" class="logo-esquina">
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
    <form method="POST" class="form-ficha">
    <h2>Altas de Pacientes</h2>
        <div class="fila">
            <label>Nombre</label>
            <input type="text" name="nombre" required>
        </div>
        <div class="fila">
            <label>Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento">
        </div>
        <div class="fila">
            <label>Celular</label>
            <input type="text" name="celular">
        </div>
        <div class="fila">
            <label>Correo</label>
            <input type="email" name="correo">
        </div>
        <div class="fila">
            <label>Edad</label>
            <input type="number" name="edad">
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
            <input type="text" name="nacionalidad">
        </div>
        <div class="fila">
            <label>Ocupación</label>
            <input type="text" name="ocupacion">
        </div>
        <div class="fila">
            <label>Religión</label>
            <input type="text" name="religion">
        </div>
        <div class="fila-boton">
            <input type="submit" value="Guardar">
        </div>
    </form>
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
</body>
</html>
