<?php
session_start();
require_once "../login/php/config.php";

if (!isset($_SESSION["id"])) {
    die("No autorizado.");
}

$id = $_SESSION["id"];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];

// Actualizar información
$sql = "UPDATE usuarios SET email = ?, telefono = ?, direccion = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $email, $telefono, $direccion, $id);

if ($stmt->execute()) {
    echo "<script>
            alert('Datos actualizados correctamente.');
            window.location.href = 'info_usuario.php?limpio=1';
          </script>";
} else {
    echo "<script>
            alert('Error al actualizar los datos.');
            window.location.href = 'info_usuario.php';
          </script>";
}
?>
