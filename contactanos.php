<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars($_POST["nombre"]);
    $email = htmlspecialchars($_POST["email"]);
    $asunto = htmlspecialchars($_POST["asunto"]);
    $mensaje = htmlspecialchars($_POST["mensaje"]);

   
    $destinatario = "whitedani26897@gmail.com";
    $contenido = "De: $nombre\nCorreo: $email\nAsunto: $asunto\n\nMensaje:\n$mensaje";

  
    $headers = "From: $email\r\nReply-To: $email\r\n";

    if (mail($destinatario, "Nuevo mensaje de contacto", $contenido, $headers)) {
        $exito = "✅ ¡Tu mensaje fue enviado con éxito!";
    } else {
        $error = "❌ Ocurrió un error al enviar el mensaje. Intenta nuevamente.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shoes World | Contacto</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/skeleton/2.0.4/skeleton.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilo.css">
</head>

    <style>
        .contact-container { margin-top: 50px; }
        .contact-info {
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            font-size: medium;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .map-container iframe {
            width: 100%;
            height: 300px;
            border: none;
            border-radius: 10px;
        }
        .btn-send {
            background-color: var(--rojo);
            color: white;
            border: none;
        }
        .btn-send:hover { background-color: #df0303ff; }
    </style>

<body>

<header id="header" class="header">
  <div class="header-container">
    <!-- LOGO -->
    <div class="logo-container">
      <a href="index.html">
        <img src="login/logo.png" alt="Logo de la empresa" id="logo">
      </a>
    </div>

    <div class="menu-toggle" id="menu-toggle">
      <span></span>
      <span></span>
      <span></span>
    </div>

    <!-- Menú de navegación -->
    <nav class="navct" id="nav-menu">
      <ul>
        <li><a href="index.html">Inicio</a></li>
        <li><a href="productos.php">Productos</a></li>
        <li><a href="SobreNosotros.html">Sobre Nosotros</a></li>
        <li><a href="contactanos.php">Contacto</a></li>
        <li><a href="dashboard.php">Dashboard</a></li>
      </ul>
    </nav>

    <!-- CARRITO -->
    <div class="carrito-container">
      <div class="submenu">
        <img src="css/img/cart.png" alt="" id="img-carrito">
        <div id="carrito">
          <table id="lista-carrito" class="u-full-width">
            <thead>
              <tr>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th></th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
          <a href="#" id="vaciar-carrito" class="button u-full-width">Vaciar Carrito</a>
        </div>
      </div>
    </div>
  </div>
</header>

<div class="container contact-container">
    <div class="row g-4">
        <!-- Columna izquierda -->
        <div class="col-md-5">
            <div class="contact-info">
                <h3>📍 Contáctanos</h3>
                <p>Puedes contactarnos por teléfono o correo electrónico para obtener ayuda o más información.</p>
                <p><strong>Dirección:</strong><br>Plaza media luna, 1er nivel, Cabarete 57604, República Dominicana</p>
                <p><strong>Teléfonos:</strong><br>849-248-4026</p
                <p><strong>Email:</strong><br>shoesworld@gmail.com</p>
            </div>
        </div>

        <!-- Columna derecha -->
        <div class="col-md-7">
            <div class="contact-info">
                <h3>💬 Comunícate con nosotros</h3>
                <?php if(isset($exito)) echo "<div class='alert alert-success'>$exito</div>"; ?>
                <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                <form method="POST" action="">
                    <div class="mb-3">
                        <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="asunto" class="form-control" placeholder="Asunto" required>
                    </div>
                    <div class="mb-3">
                        <textarea name="mensaje" class="form-control" rows="5" placeholder="Tu mensaje" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-send w-100">Enviar mensaje</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Mapa -->
    <div class="map-container mt-5">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3761.2295271065953!2d-70.4148!3d19.7566!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8eaffb0ef79b3a13%3A0x6bcd44e2465a09e8!2sCabarete%2C%20Dominican%20Republic!5e0!3m2!1sen!2sdo!4v0000000000000"
            allowfullscreen="" loading="lazy">
        </iframe>
    </div>
</div>

  <footer>
    <p>© 2025 Shoes World — Todos los derechos reservados | <a href="contactanos.php">Contáctanos</a></p>
  </footer>

<script>
  const menuToggle = document.getElementById('menu-toggle');
  const navMenu = document.getElementById('nav-menu');

  menuToggle.addEventListener('click', () => {
    navMenu.classList.toggle('active');
  });
</script>

<script src="script.js"></script>

</body>
</html>