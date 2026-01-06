<?php
include('../login/php/config.php');
session_start();
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== 'admin') {
  echo "<script>
        alert('Acceso denegado. Solo el administrador puede acceder a esta sección.');
        window.location.href = '../dashboard.php';
    </script>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Productos | AdminLTE + PHP + MySQL</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/datatables.net-bs4@1.11.5/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/datatables.net@1.11.5/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/datatables.net-bs4@1.11.5/js/dataTables.bootstrap4.min.js"></script>


</head>

<body class="hold-transition sidebar-mini layout-fixed">

  <div class="wrapper">

    <!-- SIDEBAR -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <a href="../dashboard.php" class="brand-link">
        <img id="logo" src="../login/logo.png" class="brand-image img-circle elevation-3"
          style="opacity:.8">
        <span class="brand-text font-weight-light">AdminLTE</span>
      </a>
      <div class="sidebar">
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column">
            <li class="nav-item"><a href="usuarios.php" class="nav-link"><i class="nav-icon fas fa-users"></i>
                <p>Usuarios</p>
              </a></li>
            <li class="nav-item"><a href="suplidores.php" class="nav-link"><i class="nav-icon fas fa-users"></i>
                <p>Suplidores</p>
              </a></li>
            <li class="nav-item"><a href="gestion_productos.php" class="nav-link active"><i
                  class="nav-icon fas fa-boxes"></i>
                <p>Productos</p>
              </a></li>
          </ul>
        </nav>
      </div>
    </aside>

    <!-- CONTENIDO -->
    <div class="content-wrapper p-3">
      <section class="content">
        <div class="container-fluid">
          <div class="mb-3">
            <button class="btn btn-primary" id="btnNuevo"><i class="fas fa-plus"></i> Nuevo Producto</button>
          </div>
          <div class="card">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-table"></i> Lista de Productos</h3>
            </div>
            <div class="card-body">
              <table id="tablaProductos" class="table table-bordered table-striped w-100">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio Original</th>
                    <th>Precio Oferta</th>
                    <th>Categoría</th>
                    <th>Marca</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
              </table>
            </div>
          </div>
        </div>
      </section>
    </div>

    <!-- MODAL -->
    <div class="modal fade" id="modalProducto" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <form id="formProducto" enctype="multipart/form-data">
            <div class="modal-header bg-primary text-white">
              <h5 class="modal-title">Agregar Producto</h5>
              <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
              <input type="hidden" id="id_producto" name="id_producto">
              <div class="form-group">
                <label>Nombre del Producto</label>
                <input type="text" id="nombre_producto" name="nombre_producto" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Precio Original</label>
                <input type="number" id="precio_original" name="precio_original" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Precio Oferta</label>
                <input type="number" id="precio_oferta" name="precio_oferta" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Imagen del producto</label>
                <input type="file" name="imagen_producto" id="imagen_producto" accept="image/*" class="form-control">
              </div>
              <div class="form-group">
                <label>Categoría</label>
                <select id="categoria" name="categoria" class="form-control" required>
                  <option value="">Seleccione una categoría</option>
                  <option value="Deportivo">Deportivo</option>
                  <option value="Casual">Casual</option>
                  <option value="Formal">Formal</option>
                </select>
              </div>
              <div class="form-group">
                <label>Marca</label>
                <input type="text" id="marca_producto" name="marca_producto" class="form-control" required>
              </div>
            </div>
            <div class="modal-footer">
              <button class="btn btn-secondary" data-dismiss="modal" type="button">Cancelar</button>
              <button class="btn btn-success" type="submit">Guardar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    $(document).ready(function () {
      const tabla = $('#tablaProductos').DataTable({
        ajax: 'obtener_productos.php',
        columns: [
          { data: 'id_producto' },
          { data: 'nombre_producto' },
          { data: 'precio_original' },
          { data: 'precio_oferta' },
          { data: 'categoria' },
          { data: 'marca_producto' },
          {
            data: null, render: function (data) {
              return `
                <button class="btn btn-warning btn-sm editar"><i class="fas fa-edit"></i></button>
                <button class="btn btn-danger btn-sm eliminar ml-1"><i class="fas fa-trash-alt"></i></button>`;
            }
          }
        ],
        language: { url: "https://cdn.datatables.net/plug-ins/1.11.5/i18n/es_es.json" }
      });

      // NUEVO PRODUCTO
      $('#btnNuevo').click(() => {
        $('#formProducto')[0].reset();
        $('#id_producto').val('');
        $('.modal-title').text('Agregar Producto');
        $('#modalProducto').modal('show');
      });

      // GUARDAR PRODUCTO (CON IMAGEN)
      $('#formProducto').submit(function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        const url = $('#id_producto').val() ? 'actualizar_producto.php' : 'guardar_producto.php';

        $.ajax({
          url: url,
          type: 'POST',
          data: formData,
          contentType: false,
          processData: false,
          success: function (res) {
            alert(res);
            $('#modalProducto').modal('hide');
            tabla.ajax.reload();
          },
          error: function () {
            alert('Error al enviar los datos.');
          }
        });
      });

      // EDITAR
      $('#tablaProductos').on('click', '.editar', function () {
        const data = tabla.row($(this).parents('tr')).data();
        $('#id_producto').val(data.id_producto);
        $('#nombre_producto').val(data.nombre_producto);
        $('#precio_original').val(data.precio_original);
        $('#precio_oferta').val(data.precio_oferta);
        $('#categoria').val(data.categoria);
        $('#marca_producto').val(data.marca_producto);
        $('.modal-title').text('Editar Producto');
        $('#modalProducto').modal('show');
      });

      // ELIMINAR
      $('#tablaProductos').on('click', '.eliminar', function () {
        const data = tabla.row($(this).parents('tr')).data();
        if (confirm(`¿Eliminar el producto "${data.nombre_producto}"?`)) {
          $.post('eliminar_producto.php', { id: data.id_producto }, function (res) {
            alert(res);
            tabla.ajax.reload();
          });
        }
      });
    });
  </script>

</body>

</html>
