<?php
include('../login/php/config.php');
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== 'admin') {
    http_response_code(403);
    echo "Acceso denegado";
    exit;
}

header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT id, usuario, email, rol FROM usuarios ORDER BY id DESC";
$result = $conn->query($sql);

$usuarios = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $usuarios[] = [
            'id' => $row['id'],
            'nombre' => $row['usuario'],
            'email' => $row['email'],
            'rol' => $row['rol']
        ];
    }
}

echo json_encode(['data' => $usuarios]);
$conn->close();
?>

