<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shoes World | Productos</title>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/skeleton/2.0.4/skeleton.min.css">
    <link rel="stylesheet" href="css/estilo.css">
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
            <nav class="navct">
                <ul>
                    <li><a href="index.html">Inicio</a></li>
                    <li><a href="productos.php" class="active">Productos</a></li>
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

    <!-- SECCIÓN DE PRODUCTOS -->
    <main class="container">
        <h2 class="text-center">Nuestros Productos</h2>

        <?php
        include 'login/php/config.php';
        $buscar = '';

        // ----- PAGINACIÓN -----
        $productosPorPagina = 9;

        $pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
        if ($pagina < 1)
            $pagina = 1;

        $offset = ($pagina - 1) * $productosPorPagina;

        // ----- BÚSQUEDA -----
        if (isset($_GET['buscar'])) {
            $buscar = trim($_GET['buscar']);
        }
        ?>
        <div class="buscador-productos">
            <form method="GET" action="productos.php" class="buscador-form">
                <input type="text" name="buscar" id="buscador" placeholder="Buscar productos..."
                    value="<?php echo htmlspecialchars($buscar); ?>">
                <button type="submit" class="submit-buscador"></button>
            </form>
        </div>

        <div id="lista-tenis" class="container">

            <?php

            $sqlTotal = "SELECT COUNT(*) AS total FROM productos";
            if ($buscar !== '') {
                $safe = $conn->real_escape_string($buscar);
                $sqlTotal .= " WHERE nombre_producto LIKE '%$safe%' OR marca_producto LIKE '%$safe%'";
            }

            $resTotal = $conn->query($sqlTotal);
            $totalProductos = $resTotal->fetch_assoc()['total'];
            $totalPaginas = ceil($totalProductos / $productosPorPagina);

            $sql = "SELECT * FROM productos";
            if ($buscar !== '') {
                $safe = $conn->real_escape_string($buscar);
                $sql .= " WHERE nombre_producto LIKE '%$safe%' OR marca_producto LIKE '%$safe%'";
            }

            $sql .= " ORDER BY fecha_creacion DESC LIMIT $offset, $productosPorPagina";

            $query = $conn->query($sql);

            if ($query && $query->num_rows > 0) {
                $contador = 0;

                while ($row = $query->fetch_assoc()) {

                    // ABRIR FILA CADA 3 PRODUCTOS
                    if ($contador % 3 == 0) {
                        echo '<div class="row">';
                    }
                    ?>

                    <div class="four columns">
                        <div class="card">
                            <img src="<?php echo htmlspecialchars($row['imagen_producto']); ?>"
                                alt="<?php echo htmlspecialchars($row['nombre_producto']); ?>" class="u-full-width">

                            <div class="info-card">
                                <h4><?php echo htmlspecialchars($row['nombre_producto']); ?></h4>
                                <p>Marca: <?php echo htmlspecialchars($row['marca_producto']); ?></p>

                                <div class="estrellas">★★★★☆</div>

                                <p class="precio">
                                    <del>$<?php echo number_format($row['precio_original'], 2); ?></del>
                                    <span class="pull-right">$<?php echo number_format($row['precio_oferta'], 2); ?></span>
                                </p>

                                <a href="#" class="u-full-width button button-primary agregar-carrito"
                                    data-id="<?php echo $row['id_producto']; ?>">
                                    Agregar al carrito
                                </a>
                            </div>
                        </div>
                    </div>

                    <?php
                    $contador++;

                    // CERRAR FILA CADA 3 PRODUCTOS
                    if ($contador % 3 == 0) {
                        echo '</div>';
                    }
                }

                // Si queda una fila incompleta, cerrarla
                if ($contador % 3 != 0) {
                    echo '</div>';
                }
            } else {
                echo "<p class='text-center'>No hay productos disponibles en este momento.</p>";
            }

            ?>

            <div class="paginacion" style="text-align:center; margin:20px 0;">

                <?php if ($pagina > 1): ?>
                    <a class="button"
                        href="productos.php?pagina=<?php echo $pagina - 1; ?>&buscar=<?php echo $buscar; ?>">Anterior</a>
                <?php endif; ?>

                <?php
                for ($i = 1; $i <= $totalPaginas; $i++) {
                    echo '<a class="button ' . ($i == $pagina ? 'button-primary' : '') .
                        '" style="margin: 0 5px;" href="productos.php?pagina=' . $i . '&buscar=' . $buscar . '">' . $i . '</a>';
                }
                ?>

                <?php if ($pagina < $totalPaginas): ?>
                    <a class="button"
                        href="productos.php?pagina=<?php echo $pagina + 1; ?>&buscar=<?php echo $buscar; ?>">Siguiente</a>
                <?php endif; ?>

            </div>


        </div>
    </main>

    <footer>
        <p>© 2025 Shoes World — Todos los derechos reservados | <a href="contactanos.php">Contáctanos</a></p>
    </footer>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="script.js"></script>

</body>

</html>