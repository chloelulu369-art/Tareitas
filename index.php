<?php
include 'conexion.php';
$tareas_pendientes = "SELECT * FROM tareas WHERE estado=0";
$res_tareas = mysqli_query($conexion, $tareas_pendientes);

if (isset($_POST['completada'])) {
    $id = $_POST['id'];
    $completado_por = $_POST['completado'];

    if (!empty($id)) {
        $sql = "UPDATE tareas SET estado = 1, completado = '$completado_por', fecha_final = NOW() WHERE id = '$id'";
        mysqli_query($conexion, $sql);
        header("Location: index.php");
        exit();
    } else {
        print "Error: ID de tarea no proporcionado.";
    }
}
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
    <div class="tripas">
        <?php include 'header.php'; ?>
        <h1 class="titulo"> Tareas pendientes</h1>
        <?php
        while ($fila = mysqli_fetch_assoc($res_tareas)) { ?>
            <details>
                <summary>
                    <?php echo $fila['nombre']; ?> <br>
                    <?php echo $fila['prioridad']; ?>
                </summary>
                <p>Descripción: <?php echo $fila['descripcion']; ?></p><br>
                <p>asignado para: <?php echo $fila['asignado']; ?></p><br>
                <p> echo por: <?php echo $fila['made']; ?></p><br>
                <?php if (!empty($fila['imagen_url'])) { ?>
                    <img src="<?php echo $fila['imagen_url']; ?>"><br>
                <?php }
                $sqlpasos = "SELECT * FROM pasos WHERE id_tareas = '" . $fila['id'] . "' ORDER BY orden ASC";
                $res_pasos = mysqli_query($conexion, $sqlpasos);
                while ($paso = mysqli_fetch_assoc($res_pasos)) { ?>
                    <li> <?php echo $paso['orden']; ?><?php echo $paso['texto']; ?></li><br>
                <?php } ?>
                <form action="index.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
                    <label>completada por:</label><select name="completado">
                        <option value="Chloe" <?php if (($datos_tarea['completado'] ?? '') == 'Chloe') echo 'selected'; ?>>Chloe</option>
                        <option value="Shana" <?php if (($datos_tarea['completado'] ?? '') == 'Shana') echo 'selected'; ?>>Shana</option>
                        <option value="Profesional" <?php if (($datos_tarea['completado'] ?? '') == 'Profesional') echo 'selected'; ?>>Profesional</option>
                    </select>
                    <button class="btn_accion" type="submit" name="completada">Guardar</button><br>
                </form>
                <a class="btn_accion" href="tareas.php?id=<?php echo $fila['id']; ?>">Editar</a><br>
            </details>
        <?php } ?>
    </div>
</body>

</html>