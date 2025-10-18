<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar nuevo producto</title>
    <link rel="stylesheet" href="css/crud.css">
</head>
<body>

<h2>Registrar nuevo producto</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="nombre" placeholder="Nombre del producto" required>
    <textarea name="descripcion" placeholder="Descripción" required></textarea>
    <input type="number" step="0.01" name="precio" placeholder="Precio" required>
    <select name="categoria">
        <option value="Audífonos">Audífonos</option>
        <option value="Mouse">Mouse</option>
        <option value="Teclado">Teclado</option>
        <option value="Control">Control</option>
        <option value="Otros">Otros</option>
    </select>
    <input type="file" name="imagen" accept="image/*" required>
    <button type="submit">Guardar producto</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $precio = $_POST["precio"];
    $categoria = $_POST["categoria"];

    // Crear carpeta 'img' si no existe
    if (!is_dir("img")) {
        mkdir("img", 0777, true);
    }

    // Generar nombre único para la imagen
    $nombreImagen = uniqid() . "_" . basename($_FILES["imagen"]["name"]);
    $ruta = "img/" . $nombreImagen;

    // Verificar si se subió correctamente
    if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta)) {
        $sql = "INSERT INTO productos (nombre, descripcion, precio, categoria, imagen) 
                VALUES ('$nombre', '$descripcion', '$precio', '$categoria', '$ruta')";
        if ($conexion->query($sql)) {
            echo "<p style='color: green;'>✅ Producto registrado correctamente.</p>";
        } else {
            echo "<p style='color: red;'>❌ Error al guardar en la base de datos: " . $conexion->error . "</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Error al subir la imagen.</p>";
    }
}
?>
</body>
</html>