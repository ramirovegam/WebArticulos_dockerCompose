<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Productos</title>
    <link rel="stylesheet" href="css/crud.css">
</head>
<body>

<h2>Lista de productos</h2>

<table>
    <tr>
        <th>Imagen</th>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Precio</th>
        <th>Categoría</th>
        <th>Acciones</th>
    </tr>

    <?php
    $resultado = $conexion->query("SELECT * FROM productos");

    while ($producto = $resultado->fetch_assoc()) {
        echo "<tr>
                <td><img src='" . $producto["imagen"] . "' alt='Imagen del producto'></td>
                <td>" . $producto["nombre"] . "</td>
                <td>" . $producto["descripcion"] . "</td>
                <td>$" . number_format($producto["precio"], 2) . "</td>
                <td>" . $producto["categoria"] . "</td>
                <td>
                    <a class='btn' href='editar.php?id=" . $producto["id"] . "'>Editar</a>
                    <a class='btn' href='eliminar.php?id=" . $producto["id"] . "' onclick='return confirm(\"¿Seguro que deseas eliminar este producto?\")'>Eliminar</a>
                </td>
              </tr>";
    }
    ?>
</table>

</body>
</html>
