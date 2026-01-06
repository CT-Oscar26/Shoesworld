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
    $usuario = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $rol = trim($_POST['rol'] ?? '');

    if ($id <= 0 || empty($usuario) || empty($email) || empty($rol)) {
        echo "Error: Todos los campos son obligatorios";
        exit;
    }

    // Verificar si el email ya existe en otro usuario
    $check = $conn->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
    $check->bind_param("si", $email, $id);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows > 0) {
        echo "Error: El email ya está registrado en otro usuario";
        $check->close();
        exit;
    }
    $check->close();

    $stmt = $conn->prepare("UPDATE usuarios SET usuario = ?, email = ?, rol = ? WHERE id = ?");
    $stmt->bind_param("sssi", $usuario, $email, $rol, $id);

    if ($stmt->execute()) {
        echo "Usuario actualizado correctamente";
    } else {
        echo "Error al actualizar usuario: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "Error: Método no permitido";
}

$conn->close();
?>

