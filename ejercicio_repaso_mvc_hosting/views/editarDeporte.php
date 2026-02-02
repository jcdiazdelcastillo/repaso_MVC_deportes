<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="views/styles/styles.css">
    <title>Document</title>
</head>
<body id="editar_deporte">
    <h3>Editar deporte</h3>
    <form method="POST" enctype="multipart/form-data" action="index.php?controller=Deportes&action=editarDeporte&idDeporte=<?php echo $datos['idDeporte']; ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo $datos['nombreDep']; ?>">

        <label>Precio:</label>
        <input type="number" name="precio" value="<?php echo $datos['precio']; ?>">

        <label>Imagen actual:</label>
        <?php
        if (!empty($datos['imagen'])) {
            echo "<div><img src='" . $datos['imagen'] . "'></div>";
        } else {
            echo "<p>No hay imagen</p>";
        }
        ?>

        <label>Cambiar imagen:</label>
        <input type="file" name="imagen" value="<?php echo $datos['imagen']; ?>">

        <input type="submit" value="Actualizar Deporte">
    </form>

    <a href="index.php?controller=Deportes&action=listarDeportes" class="volverAtras">Volver a Gestión de Deportes</a>
</body>
</html>