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
<title>Gestión de Usuarios | AdminLTE + PHP + MySQL</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs4@1.11.5/css/dataTables.bootstrap4.min.css">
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
      <img src="../login/logo.png" class="brand-image img-circle elevation-3" style="opacity:.8">
      <span class="brand-text font-weight-light">AdminLTE</span>
    </a>
    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column">
          <li class="nav-item"><a href="usuarios.php" class="nav-link active"><i class="nav-icon fas fa-users"></i><p>Usuarios</p></a></li>
          <li class="nav-item"><a href="suplidores.php" class="nav-link"><i class="nav-icon fas fa-users"></i><p>Suplidores</p></a></li>
           <li class="nav-item"><a href="gestion_productos.php" class="nav-link"><i class="nav-icon fas fa-truck"></i><p>Productos</p></a></li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- CONTENIDO -->
  <div class="content-wrapper p-3">
    <section class="content">
      <div class="container-fluid">
        <div class="mb-3">
          <button class="btn btn-primary" id="btnNuevo"><i class="fas fa-user-plus"></i> Nuevo Usuario</button>
        </div>
        <div class="card">
          <div class="card-header"><h3 class="card-title"><i class="fas fa-table"></i> Lista de Usuarios</h3></div>
          <div class="card-body">
            <table id="tablaUsuarios" class="table table-bordered table-striped w-100">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nombre</th>
                  <th>Email</th>
                  <th>Rol</th>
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
  <div class="modal fade" id="modalUsuario" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="formUsuario">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title">Agregar Usuario</h5>
            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
          </div>
          <div class="modal-body">
            <input type="hidden" id="id">
            <div class="form-group">
              <label>Nombre de Usuario</label>
              <input type="text" id="nombre" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Email</label>
              <input type="email" id="email" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Contraseña</label>
              <input type="password" id="contrasena" class="form-control" placeholder="Dejar en blanco para mantener la actual (solo al editar)">
            </div>
            <div class="form-group">
              <label>Rol</label>
              <select id="rol" class="form-control" required>
                <option value="">Seleccione un rol</option>
                <option value="admin">Administrador</option>
                <option value="cliente">Cliente</option>
              </select>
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
$(document).ready(function() {
  const tabla = $('#tablaUsuarios').DataTable({
    ajax: 'obtener_usuarios.php',
    columns: [
      { data: 'id' },
      { data: 'nombre' },
      { data: 'email' },
      { data: 'rol' },
      { data: null, render: function (data) {
          return `<button class="btn btn-warning btn-sm editar"><i class="fas fa-edit"></i></button>
                  <button class="btn btn-danger btn-sm eliminar ml-1"><i class="fas fa-trash-alt"></i></button>`;
        }
      }
    ],
    language: { url: "https://cdn.datatables.net/plug-ins/1.11.5/i18n/es_es.json" }
  });

  $('#btnNuevo').click(() => {
    $('#formUsuario')[0].reset();
    $('#id').val('');
    $('#contrasena').attr('placeholder', 'Ingrese la contraseña');
    $('.modal-title').text('Agregar Usuario');
    $('#modalUsuario').modal('show');
  });

  $('#formUsuario').submit(function(e) {
    e.preventDefault();
    const datos = {
      id: $('#id').val(),
      nombre: $('#nombre').val(),
      email: $('#email').val(),
      rol: $('#rol').val(),
      contrasena: $('#contrasena').val()
    };
    const url = datos.id ? 'actualizar_usuario.php' : 'guardar_usuario.php';
    $.post(url, datos, function(res) {
      alert(res);
      $('#modalUsuario').modal('hide');
      tabla.ajax.reload();
    });
  });

  $('#tablaUsuarios').on('click', '.editar', function() {
    const data = tabla.row($(this).parents('tr')).data();
    $('#id').val(data.id);
    $('#nombre').val(data.nombre);
    $('#email').val(data.email);
    $('#rol').val(data.rol);
    $('#contrasena').val('');
    $('#contrasena').attr('placeholder', 'Dejar en blanco para mantener la actual');
    $('.modal-title').text('Editar Usuario');
    $('#modalUsuario').modal('show');
  });

  $('#tablaUsuarios').on('click', '.eliminar', function() {
    const data = tabla.row($(this).parents('tr')).data();
    if (confirm(`¿Eliminar a ${data.nombre}?`)) {
      $.post('eliminar_usuario.php', { id: data.id }, function(res) {
        alert(res);
        tabla.ajax.reload();
      });
    }
  });
});
</script>

</body>
</html>
