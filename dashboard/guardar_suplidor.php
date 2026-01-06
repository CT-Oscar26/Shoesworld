<?php
include('../login/php/config.php');
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== 'admin') {
    echo "Acceso denegado";
    exit;
}

header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');

    if (empty($nombre) || empty($email) || empty($telefono) || empty($direccion)) {
        echo "Error: Todos los campos son obligatorios";
        exit;
    }

    // Verificar si el email ya existe
    $check = $conn->prepare("SELECT id_suplidor FROM suplidores WHERE email_suplidor = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows > 0) {
        echo "Error: El email ya está registrado";
        $check->close();
        exit;
    }
    $check->close();

    $stmt = $conn->prepare("INSERT INTO suplidores (nombre_suplidor, email_suplidor, telefono_suplidor, direccion_suplidor) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $email, $telefono, $direccion);

    if ($stmt->execute()) {
        echo "Suplidor agregado correctamente";
    } else {
        echo "Error al agregar suplidor: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "Error: Método no permitido";
}

$conn->close();
?>

