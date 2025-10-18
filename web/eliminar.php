<?php
include("conexion.php");

// Verificar si se recibió el ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Intentar eliminar el producto
    $eliminar = $conexion->query("DELETE FROM productos WHERE id = $id");

    if ($eliminar) {
        $mensaje = "✅ Producto eliminado correctamente.";
    } else {
        $mensaje = "❌ Error al eliminar el producto.";
    }
} else {
    $mensaje = "ID no proporcionado.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Producto</title>
    <link rel="stylesheet" href="css/crud.css">
</head>
<body>
    <h2>Eliminar Producto</h2>
    <div class="mensaje">
        <p><?php echo $mensaje; ?></p>
         <a href='productos.php'>Volver a la lista de productos</a>
    </div>
</body>
</html>