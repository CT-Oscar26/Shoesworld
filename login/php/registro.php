<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST["usuario"]);
    $email = trim($_POST["email"]);
    $contrasena = trim($_POST["contrasena"]);

  
    if (empty($usuario) || empty($email) || empty($contrasena)) {
        echo "<script>alert('Por favor completa todos los campos.'); window.history.back();</script>";
        exit;
    }

    // Verificar si el usuario o el email ya existen
    $check_sql = "SELECT id FROM usuarios WHERE usuario = ? OR email = ?";
    if ($check_stmt = $conn->prepare($check_sql)) {
        $check_stmt->bind_param("ss", $usuario, $email);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            echo "<script>alert('El usuario o correo ya están registrados. Intenta con otros.'); window.history.back();</script>";
            $check_stmt->close();
            $conn->close();
            exit;
        }
        $check_stmt->close();
    }

    $hash = password_hash($contrasena, PASSWORD_DEFAULT);


    $sql = "INSERT INTO usuarios (usuario, email, contrasena) VALUES (?, ?, ?)";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sss", $usuario, $email, $hash);

        if ($stmt->execute()) {
            echo "<script>alert('Registro exitoso. Ahora puedes iniciar sesión.'); window.location.href='../inicio.php';</script>";
        } else {
            echo "<script>alert('Error al registrar el usuario. Intenta de nuevo.'); window.history.back();</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Error en la conexión con la base de datos.'); window.history.back();</script>";
    }

    $conn->close();
}
?>
