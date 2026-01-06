<?php
session_start();
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST["usuario"]);
    $contrasena = trim($_POST["contrasena"]);

    if (empty($usuario) || empty($contrasena)) {
        echo "<script>alert('Por favor completa todos los campos.'); window.location.href='inicio.php';</script>";
        exit;
    }


    $sql = "SELECT id, usuario, contrasena, rol FROM usuarios WHERE usuario = ?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $usuario_bd, $contrasena_bd, $rol_bd);
            $stmt->fetch();

            if (password_verify($contrasena, $contrasena_bd)) {

                $_SESSION["loggedin"] = true;
                $_SESSION["id"] = $id;
                $_SESSION["usuario"] = $usuario_bd;
                $_SESSION["rol"] = $rol_bd;

                if ($rol_bd === 'admin'):
                    header("location: ../../dashboard.php");
                else:
                    header("location: ../../index.html");
                endif;

                exit;
            } else {
                echo "<script>alert('Contraseña incorrecta.'); window.location.href='../inicio.php';</script>";
            }
        } else {
            echo "<script>alert('Usuario no encontrado.'); window.location.href='../inicio.php';</script>";
        }

        $stmt->close();
    }
}

$conn->close();
?>