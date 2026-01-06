<?php
include ('../login/php/config.php');

$id = $_POST['id_producto'];
$nombre = $_POST['nombre_producto'];
$marca = $_POST['marca_producto'];
$precio_original = $_POST['precio_original'];
$precio_oferta = $_POST['precio_oferta'];
$categoria = $_POST['categoria'];

// Obtener imagen anterior
$result = $conn->query("SELECT imagen_producto FROM productos WHERE id_producto = $id");
$row = $result->fetch_assoc();
$imagen_actual = $row['imagen_producto'];

// Si se sube nueva imagen
if (!empty($_FILES['imagen_producto']['name'])) {

    $carpetaFisica = '../uploads/';  // ruta real en el servidor
    $carpetaPublica = 'uploads/';    // lo que se guarda en la BD

    if (!is_dir($carpetaFisica)) {
        mkdir($carpetaFisica, 0755, true);
    }

    $nombreArchivo = uniqid() . '_' . basename($_FILES['imagen_producto']['name']);
    $rutaFisica = $carpetaFisica . $nombreArchivo;
    $rutaPublica = $carpetaPublica . $nombreArchivo;

    if (move_uploaded_file($_FILES['imagen_producto']['tmp_name'], $rutaFisica)) {

        // Eliminar la imagen anterior
        if (!empty($imagen_actual) && file_exists('../' . $imagen_actual)) {
            unlink('../' . $imagen_actual);
        }

        // Guardar solo la ruta pública
        $imagen_actual = $rutaPublica;
    }
}



$stmt = $conn->prepare("UPDATE productos SET nombre_producto=?, marca_producto=?, precio_original=?, precio_oferta=?, imagen_producto=?, categoria=? WHERE id_producto=?");
$stmt->bind_param("ssddssi", $nombre, $marca, $precio_original, $precio_oferta, $imagen_actual, $categoria, $id);

if ($stmt->execute()) {
    echo "Producto actualizado correctamente.";
} else {
    echo "Error al actualizar: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
