<html>
    <head>
        <link href="eu.css" rel="stylesheet" type="text/css">
        <meta charset="utf-8">
    </head>
<body>
<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate");

// 1. ACTIVAR REPORTES DE ERROR (Esto quitará la pantalla en blanco y nos dirá el error)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('db.php'); 

// INICIALIZAR INTENTOS Y BLOQUEO
if (!isset($_SESSION['intentos'])) {
    $_SESSION['intentos'] = 0;
}

if (!isset($_SESSION['bloqueo'])) {
    $_SESSION['bloqueo'] = 0;
}

//  VERIFICAR SI ESTÁ BLOQUEADO
if (time() < $_SESSION['bloqueo']) {
    $tiempo = $_SESSION['bloqueo'] - time();
    echo "<h1>Sistema bloqueado</h1><br>";
    echo "<p>Intenta nuevamente en $tiempo segundos</p><br>";
    echo "<a href='inicio.php'>Volver</a>";
    exit();
}

// 2. REVISAR SI LLEGAN LOS DATOS
if (!isset($_POST['usuario']) || !isset($_POST['password'])) {
    die("Error: No se están recibiendo los datos del formulario. Revisa que en index.php los input tengan name='usuario' y name='password'.");
}

$usuario_ingresado = $_POST['usuario'];
$password_ingresado = $_POST['password'];

// 3. LA CONSULTA
$consulta = "SELECT * FROM dbusuarios WHERE usuario='$usuario_ingresado' AND contrasena='$password_ingresado'";

$resultado = mysqli_query($conexion, $consulta);

// 4. REVISAR SI LA CONSULTA FALLÓ (Por ejemplo, si la tabla no se llama dbusuarios)
if (!$resultado) {
    die("Error en la consulta SQL: " . mysqli_error($conexion));
}

$filas = mysqli_num_rows($resultado);

if($filas){
    //USUARIO CORRECTO
    $_SESSION['intentos'] = 0;
    // Si los datos coinciden, saltamos a la página principal
    header("location:home.php");
    exit(); // Siempre pon exit después de un header location
} else {

    // USUARIO INCORRECTO
    $_SESSION['intentos']++;

    if ($_SESSION['intentos'] < 3) {

        echo "<script>
                alert('Usuario o contraseña incorrectos. Intento ".$_SESSION['intentos']." de 3');
                window.location='inicio.php';
              </script>";

    } else {

        // BLOQUEO 30 SEG
        $_SESSION['bloqueo'] = time() + 30;
        $_SESSION['intentos'] = 0;

        echo "<script>
                alert('Sistema bloqueado por 30 segundos');
                window.location='inicio.php';
              </script>";
    }
}
mysqli_free_result($resultado);
mysqli_close($conexion);
?>
</body>
</html>