<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Deportes</title>
    <link rel="stylesheet" href="views/styles/styles.css">
    
</head>
<body id="listar_deportes">

<h3>Gestión de Deportes</h3>

<!-- Tabla de deportes -->
<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Imagen</th>
        <th>Acciones</th>
    </tr>

    <?php
    if (!empty($datos) && is_array($datos)) { //Si $datos (index) no está vacío y es un array (que contiene todos los deportes)
        foreach ($datos as $deporte) {
            echo "<tr>";
            echo "<td>" . $deporte['idDeporte'] . "</td>";
            echo "<td>" . $deporte['nombreDep'] . "</td>";
            echo "<td>" . $deporte['precio'] . "</td>";
            echo "<td>";
            if (!empty($deporte['imagen'])) {
               echo "<img src='" . $deporte['imagen'] . "' width='100'>"; // ancho máximo 100px
            }
            echo "</td>";
            echo "<td>";
            // Botón editar
            echo "<a href='index.php?controller=Deportes&action=obtenerPorId&idDeporte=" . $deporte['idDeporte'] . "'>Editar</a> | ";
            // Botón eliminar
            echo "<a href='index.php?controller=Deportes&action=eliminarDeporte&idDeporte=" . $deporte['idDeporte'] . "'>Eliminar</a>";
            echo "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No hay deportes para mostrar</td></tr>";
    }
    ?>
</table>

<a href="index.php?controller=Usuarios&action=volverPanelPrincipal" class="volverAtras">Volver al Panel Principal</a>

</body>
</html>