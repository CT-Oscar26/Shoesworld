<?php
include('../login/php/config.php');
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== 'admin') {
    echo "Acceso denegado";
    exit;
}

header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $rol = trim($_POST['rol'] ?? '');
    $contrasena = trim($_POST['contrasena'] ?? '');

    if (empty($usuario) || empty($email) || empty($rol)) {
        echo "Error: Todos los campos son obligatorios";
        exit;
    }

    // Verificar si el email ya existe
    $check = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows > 0) {
        echo "Error: El email ya está registrado";
        $check->close();
        exit;
    }
    $check->close();

    if (empty($contrasena)) {
        $contrasena = password_hash('123456', PASSWORD_DEFAULT);
    } else {
        $contrasena = password_hash($contrasena, PASSWORD_DEFAULT);
    }

    $stmt = $conn->prepare("INSERT INTO usuarios (usuario, email, contrasena, rol) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $usuario, $email, $contrasena, $rol);

    if ($stmt->execute()) {
        echo "Usuario agregado correctamente";
    } else {
        echo "Error al agregar usuario: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "Error: Método no permitido";
}

$conn->close();
?>

