<?php
include('../login/php/config.php');
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== 'admin') {
    echo "Acceso denegado";
    exit;
}

header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id_producto'] ?? 0);

    if ($id <= 0) {
        echo "Error: ID de producto inválido";
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM productos WHERE id_producto = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "Producto eliminado correctamente";
        } else {
            echo "Error: Producto no encontrado";
        }
    } else {
        echo "Error al eliminar producto: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "Error: Método no permitido";
}

$conn->close();
?>
