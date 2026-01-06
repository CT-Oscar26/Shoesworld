<?php
include('../login/php/config.php');
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== 'admin') {
    echo "Acceso denegado";
    exit;
}

header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);

    if ($id <= 0) {
        echo "Error: ID de suplidor inválido";
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM suplidores WHERE id_suplidor = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "Suplidor eliminado correctamente";
        } else {
            echo "Error: Suplidor no encontrado";
        }
    } else {
        echo "Error al eliminar suplidor: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "Error: Método no permitido";
}

$conn->close();
?>
