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
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');

    if ($id <= 0 || empty($nombre) || empty($email) || empty($telefono) || empty($direccion)) {
        echo "Error: Todos los campos son obligatorios";
        exit;
    }

    // Verificar si el email ya existe en otro suplidor
    $check = $conn->prepare("SELECT id_suplidor FROM suplidores WHERE email_suplidor = ? AND id_suplidor != ?");
    $check->bind_param("si", $email, $id);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows > 0) {
        echo "Error: El email ya está registrado en otro suplidor";
        $check->close();
        exit;
    }
    $check->close();

    $stmt = $conn->prepare("UPDATE suplidores SET nombre_suplidor = ?, email_suplidor = ?, telefono_suplidor = ?, direccion_suplidor = ? WHERE id_suplidor = ?");
    $stmt->bind_param("ssssi", $nombre, $email, $telefono, $direccion, $id);

    if ($stmt->execute()) {
        echo "Suplidor actualizado correctamente";
    } else {
        echo "Error al actualizar suplidor: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "Error: Método no permitido";
}

$conn->close();
?>

