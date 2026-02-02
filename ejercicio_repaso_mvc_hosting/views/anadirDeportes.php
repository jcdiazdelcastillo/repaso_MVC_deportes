<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Deportes</title>
    <link rel="stylesheet" href="views/styles/styles.css">
</head>
<body id="agregar_deporte">

    <h3>Gestión de Deportes</h3>

    <!-- Formulario para añadir nuevo deporte -->
    <h4>Añadir Nuevo Deporte</h4>
    <form method="POST" enctype="multipart/form-data" action="index.php?controller=Deportes&action=agregarDeportes"> <!-- ponemos enctype porque si no no carga la imagen-->
        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Precio:</label>
        <input type="number" name="precio" required>

        <label>Imagen:</label>
        <input type="file" name="imagen">

        <input type="submit" value="Añadir Deporte">
    </form>
    <a href="index.php?controller=Usuarios&action=volverPanelPrincipal" class="volverAtras">Volver al Panel Principal</a>

</body>
</html>