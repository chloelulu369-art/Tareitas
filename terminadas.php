<?php 
include 'conexion.php';
$tareas_pendientes = "SELECT * FROM tareas WHERE estado=1";
$res_tareas = mysqli_query($conexion, $tareas_terminadas);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <?php include 'header.php'; ?>
</body>
</html>