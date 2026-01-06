<?php
include('../login/php/config.php');
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== 'admin') {
    http_response_code(403);
    echo "Acceso denegado";
    exit;
}

header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT id_producto, nombre_producto, precio_original, precio_oferta, categoria, marca_producto FROM productos ORDER BY id_producto DESC";
$result = $conn->query($sql);

$productos = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $productos[] = [
            'id_producto' => $row['id_producto'],
            'nombre_producto' => $row['nombre_producto'],
            'precio_original' => $row['precio_original'],
            'precio_oferta' => $row['precio_oferta'],
            'categoria' => $row['categoria'],
            'marca_producto' => $row['marca_producto']
        ];
    }
}

echo json_encode(['data' => $productos]);
$conn->close();
?>
