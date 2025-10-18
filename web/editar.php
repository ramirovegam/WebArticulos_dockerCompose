<?php
include("conexion.php");

$mensaje = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $resultado = $conexion->query("SELECT * FROM productos WHERE id = $id");

    if ($resultado->num_rows > 0) {
        $producto = $resultado->fetch_assoc();
    } else {
        $mensaje = "❌ Producto no encontrado.";
    }
} else {
    $mensaje = "❌ ID no proporcionado.";
}

// Procesar el formulario si se envió
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_GET['id'];
    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $precio = $_POST["precio"];
    $categoria = $_POST["categoria"];
    $imagen = $_POST["imagen"];

    $actualizar = $conexion->query("UPDATE productos SET 
        nombre='$nombre', 
        descripcion='$descripcion', 
        precio='$precio', 
        categoria='$categoria', 
        imagen='$imagen' 
        WHERE id=$id");

    if ($actualizar) {
        $mensaje = "✅ Producto actualizado correctamente.";
        // Recargar datos actualizados
        $resultado = $conexion->query("SELECT * FROM productos WHERE id = $id");
        $producto = $resultado->fetch_assoc();
    } else {
        $mensaje = "❌ Error al actualizar el producto.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link rel="stylesheet" href="css/crud.css">
</head>
<body>
    <h2>Editar Producto</h2>

    <?php if (!empty($mensaje)): ?>
        <div class="mensaje">
            <p><?php echo $mensaje; ?></p>
            <asta_productos.phpVolver a la lista de productos</a>
        </div>
    <?php endif; ?>

    <?php if (!empty($producto)): ?>
    <form method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo $producto['nombre']; ?>" required>

        <label>Descripción:</label>
        <textarea name="descripcion" required><?php echo $producto['descripcion']; ?></textarea>

        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" value="<?php echo $producto['precio']; ?>" required>

        <label>Categoría:</label>
        <input type="text" name="categoria" value="<?php echo $producto['categoria']; ?>" required>

        <label>URL de la Imagen:</label>
        <input type="text" name="imagen" value="<?php echo $producto['imagen']; ?>">

        <button type="submit">Actualizar Producto</button>
    </form>
    <?php endif; ?>
</body>
</html>