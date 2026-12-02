<?php
include 'conexion.php';
$tareas_terminadas = "SELECT * FROM tareas WHERE estado=1 ORDER BY fecha_final DESC";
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
    <video autoplay muted loop id="video-fondo">
        <source src="img/estrellas2.mp4" type="video/mp4">
    </video>
    <h1 class="titulo">Tareas terminadas</h1>
    <ul class="">
        <?php while ($fila = mysqli_fetch_assoc($res_tareas)) { ?>
            <details>
                <summary class="summary">
                    <div class="contenedor_sum">
                        <div class="contenedor_tex_terminadas">
                            <?php echo $fila['nombre']; ?> <br>
                            <H3>Terminado por</H3>
                            <?php echo $fila['completado']; ?>
                            <p>Finalizada el: <?php echo $fila['fecha_final']; ?></p>
                        </div>
                        <div class="caja_imagen">
                            <?php if (!empty($fila['imagen_url'])) { ?>
                                <img class=" imagen_terminadas" src="<?php echo $fila['imagen_url']; ?>"><br>
                            <?php } ?>
                        </div>
                    </div>
                </summary>
                <p>Descripción: <?php echo $fila['descripcion']; ?></p><br>
                <p>asignado para: <?php echo $fila['asignado']; ?></p><br>
                <p> echo por: <?php echo $fila['made']; ?></p><br>
                <?php
                $sqlpasos = "SELECT * FROM pasos WHERE id_tareas = '" . $fila['id'] . "' ORDER BY orden ASC";
                $res_pasos = mysqli_query($conexion, $sqlpasos);
                while ($paso = mysqli_fetch_assoc($res_pasos)) { ?>
                    <li> <?php echo $paso['orden']; ?><?php echo $paso['texto']; ?></li><br>
                <?php } ?>
            </details>
        <?php } ?>
    </ul>
</body>

</html>