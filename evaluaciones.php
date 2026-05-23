<!DOCTYPE html>
<html>
<head>
    <link href="eu.css" rel="stylesheet" type="text/css">
    <meta charset="utf-8">
    <title> Evaluaciones </title>
</head>
<body>
<div class="main-container">
    <img src="ima/logoH.png" class="imagen_logo"/><br>
    <h1>¿Qué deseas ver?</h1>

    <div class="tarjetas">
        <div class="card" onclick="irHistorialCli()">
            Historiales Clínicos
        </div>
        <div class="card" onclick="irAntro()">
            Evaluaciones Antropométricas
        </div>
        <div class="card" onclick="irDie()">
            Evaluaciones Dietéticas
        </div>
        <div class="card" onclick="irAnte()">
            Antecedentes
        </div>
        <div class="card" onclick="irGus()">
            Gustos y disgustos
        </div>
    </div>
    <br><br>
    <a href="home.php" class="btn-opcion1">Volver</a>
</div>
<script>
function irHistorialCli() {
    window.location.href = "historial_clinico.php";
}
function irAnte() {
    window.location.href = "antecedentes.php";
}
function irDie() {
    window.location.href = "evaluacion_dietetica.php";
}
function irAntro() {
    window.location.href = "evalua_antropometricas.php";
}
function irGus() {
    window.location.href = "disGustos.php";
}
</script>
</body>
</html>