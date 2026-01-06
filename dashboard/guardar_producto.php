<?php
include ('../login/php/config.php');


$nombre = $_POST['nombre_producto'];
$marca = $_POST['marca_producto'];
$precio_original = $_POST['precio_original'];
$precio_oferta = $_POST['precio_oferta'];
$categoria = $_POST['categoria'];
$fecha = date('Y-m-d');


$imagen_ruta = '';

if (!empty($_FILES['imagen_producto']['name'])) {

    $carpetaFisica = '../uploads/';  // ruta real en el servidor
    $carpetaPublica = 'uploads/';    // lo que se guarda en la BD

    // Crear carpeta si no existe
    if (!is_dir($carpetaFisica)) {
        mkdir($carpetaFisica, 0755, true);
    }

    // Crear nombre único
    $nombreArchivo = uniqid() . '_' . basename($_FILES['imagen_producto']['name']);
    $rutaFisica = $carpetaFisica . $nombreArchivo; // ruta real
    $rutaPublica = $carpetaPublica . $nombreArchivo; // ruta para BD

    // Subir archivo
    if (move_uploaded_file($_FILES['imagen_producto']['tmp_name'], $rutaFisica)) {
        $imagen_ruta = $rutaPublica; 
    } else {
        echo "Error al subir la imagen.";
        exit;
    }
}



$stmt = $conn->prepare("INSERT INTO productos (nombre_producto, marca_producto, precio_original, precio_oferta, imagen_producto, categoria, fecha_creacion) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssddsss", $nombre, $marca, $precio_original, $precio_oferta, $imagen_ruta, $categoria, $fecha);

if ($stmt->execute()) {
    echo "Producto agregado correctamente.";
} else {
    echo "Error al agregar producto: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
