<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-compatible" content="ie=edge">
    <title>Inicio de Sesión</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
</head>

<body>

    <div class="contenedor-formulario contenedor">
        <div class="imagen-formulario">

        </div>
        <form class="formulario" action="/shoesworld/login/php/autenticacion.php" method="POST">
            <div class="texto-formulario">
                <div class="logo-login">
                    <img src="logo.png" alt="Logo de la empresa">
                </div>
                <p>Inicia sesión con tu cuenta</p>
            </div>
            <div class="input">
                <label for="usuario">Usuario</label>
                <input name="usuario" placeholder="Ingresa tu nombre" type="text" id="usuario" required>
            </div>
            <div class="input">
                <label for="contrasena">Contraseña</label>
                <input name="contrasena" placeholder="Ingresa tu contraseña" type="password" id="contrasena" required>
            </div>
            <div class="password-olvidada">
                <a href="#">¿Olvidaste tu contraseña?</a>
            </div>
            <div class="input">
                <input type="submit" value="Login">

             <div class="text-center mt-3">
                <p class="mb-0">¿No tienes una cuenta?
                    <a href="registro.html" class="text-decoration-none fw-semibold">Regístrate aquí</a>
                </p>
            </div>
        </form>
    </div>


</body>

</html>