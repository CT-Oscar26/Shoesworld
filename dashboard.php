<?php
session_start();

// Verifica si el usuario ha iniciado sesión
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
  header("Location: login/inicio.php");
  exit;
}

$rol = $_SESSION["rol"];
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shoes World | Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/skeleton/2.0.4/skeleton.min.css">
  <link rel="stylesheet" href="css/estilo.css">
  <style>
    .usuario-info {
      text-align: right;
      margin-right: 30px;
      padding-right: 30px;
    }

    .dashboard-container {
      max-width: 1000px;
      margin: 80px auto;
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      padding: 80px;
    }

    h2 {
      text-align: center;
      color: #333;
    }

    .dashboard-menu {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
      margin-top: 40px;
    }

    .card {
      background: #fafafa;
      border-radius: 10px;
      text-align: center;
      padding: 25px;
      transition: 0.3s;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .card:hover {
      background: #111;
      color: white;
      transform: translateY(-5px);
    }

    .card a {
      color: inherit;
      text-decoration: none;
      font-weight: bold;
    }

    .logout-btn {
      color: #fff;
      background-color: #e84118;
      padding: 10px 18px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 14px;
      transition: 0.3s;
    }

    .logout-btn:hover {
      background-color: #c23616;
    }
  </style>
</head>

<body>
  <header id="header" class="header">
    <div class="header-container">
      <!-- LOGO -->
      <div class="logo-container">
        <a href="index.html">
          <img src="login/logo.png" alt="Logo de la empresa" id="logo">
        </a>
      </div>

      <!-- MENÚ -->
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

    <div class="usuario-info">
      Bienvenido, <strong><?php echo htmlspecialchars($_SESSION["usuario"]); ?></strong>
      <a href="login/php/logout.php" class="logout-btn">Cerrar sesión</a>
    </div>
    </div>
  </header>

  <div class="dashboard-container">
    <h2>Panel de Usuario - Shoes World</h2>
    <p style="text-align:center;">Selecciona una opción para comenzar</p>

    <div class="dashboard-menu">
      <div class="card"><a href="productos.php">🛍️ Ver productos</a></div>
      <div class="card"><a href="dashboard/pedidos.php">📦 Pedidos</a></div>
      <?php if ($rol === 'admin'): ?>
        <div class="card"><a href="dashboard/usuarios.php">👤Gestión de administrador</a></div>
      <?php else: ?>
        <div class="card"><a href="dashboard/info_usuario.php">👤Mi informacion</a></div>
      <?php endif; ?>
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