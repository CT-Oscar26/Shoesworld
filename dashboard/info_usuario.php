<?php
session_start();
require_once "../login/php/config.php";


if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: ../login/inicio.php");
    exit;
}

$id = $_SESSION["id"];


$sql = "SELECT usuario, email, telefono, direccion FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if (isset($_GET['limpio'])) {
    $usuario_form = ['email' => '', 'telefono' => '', 'direccion' => ''];
} else {
    $usuario_form = $usuario;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Información</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">👤 Mi Información</h2>

  
    <div class="card p-4 mb-4 shadow-sm">
        <h4>Datos actuales</h4>
        <p><strong>Usuario:</strong> <?php echo htmlspecialchars($usuario['usuario']); ?></p>
        <p><strong>Correo:</strong> <?php echo htmlspecialchars($usuario['email']); ?></p>
        <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($usuario['telefono']); ?></p>
        <p><strong>Dirección:</strong> <?php echo htmlspecialchars($usuario['direccion']); ?></p>
    </div>
<?php
    if (isset($_GET['limpio'])) {
    $_POST = array(); 
}
?>
 
    <div class="card p-4 shadow-sm">
        <h4>Actualizar información</h4>
        <form method="POST" action="actualizar_info.php">
            <div class="mb-3">
                <label class="form-label">Correo:</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($usuario_form['email']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Teléfono:</label>
                <input type="text" name="telefono" class="form-control" value="<?php echo htmlspecialchars($usuario_form['telefono']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Dirección:</label>
                <input type="text" name="direccion" class="form-control" value="<?php echo htmlspecialchars($usuario_form['direccion']); ?>" required>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary">💾 Guardar Cambios</button>
                <a href="../dashboard.php" class="btn btn-secondary">Volver</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
