<?php
include('../login/php/config.php');
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== 'admin') {
    http_response_code(403);
    echo "Acceso denegado";
    exit;
}

header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT id_suplidor, nombre_suplidor, email_suplidor, telefono_suplidor, direccion_suplidor FROM suplidores ORDER BY id_suplidor DESC";
$result = $conn->query($sql);

$suplidores = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $suplidores[] = [
            'id' => $row['id_suplidor'],
            'nombre' => $row['nombre_suplidor'],
            'email' => $row['email_suplidor'],
            'telefono' => $row['telefono_suplidor'],
            'direccion' => $row['direccion_suplidor']
        ];
    }
}

echo json_encode(['data' => $suplidores]);
$conn->close();
?>

