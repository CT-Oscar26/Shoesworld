document.addEventListener('DOMContentLoaded', function() {

  // Variables
  const carrito = document.querySelector('#carrito');
  const contenedorCarrito = document.querySelector('#lista-carrito tbody');
  const vaciarCarritoBtn = document.querySelector('#vaciar-carrito');
  const listaTenis = document.querySelector('#lista-tenis');
  let articulosCarrito = [];
  
  // Listeners
  cargarEventListeners();

  function cargarEventListeners() {
    if (listaTenis) {
      listaTenis.addEventListener('click', agregarProducto);
    }

    if (carrito) {
      carrito.addEventListener('click', eliminarProducto);
    }

    if (vaciarCarritoBtn) {
      vaciarCarritoBtn.addEventListener('click', () => {
        articulosCarrito = [];
        limpiarHTML();
        sincronizarStorage();
      });
    }

    articulosCarrito = JSON.parse(localStorage.getItem('carrito')) || [];
    carritoHTML();
  }

  // Funciones del carrito
  function agregarProducto(e) {
    e.preventDefault();
    if (e.target.classList.contains('agregar-carrito')) {
      const productoSeleccionado = e.target.parentElement.parentElement;
      leerDatosProducto(productoSeleccionado);
    }
  }

  function leerDatosProducto(producto) {
    const infoProducto = {
      imagen: producto.querySelector('img').src,
      titulo: producto.querySelector('h4').textContent,
      precio: producto.querySelector('.precio span').textContent,
      id: producto.querySelector('a').getAttribute('data-id'),
      cantidad: 1
    };

    const existe = articulosCarrito.some(prod => prod.id === infoProducto.id);
    if (existe) {
      articulosCarrito = articulosCarrito.map(prod => {
        if (prod.id === infoProducto.id) {
          prod.cantidad++;
        }
        return prod;
      });
    } else {
      articulosCarrito = [...articulosCarrito, infoProducto];
    }

    carritoHTML();
    sincronizarStorage();
  }

  function carritoHTML() {
    limpiarHTML();
    articulosCarrito.forEach(prod => {
      const { imagen, titulo, precio, cantidad, id } = prod;
      const row = document.createElement('tr');
      row.innerHTML = `
        <td><img src="${imagen}" width="70"></td>
        <td>${titulo}</td>
        <td>$${precio}</td>
        <td>${cantidad}</td>
        <td><a href="#" class="borrar-producto" data-id="${id}">X</a></td>
      `;
      contenedorCarrito.appendChild(row);
    });
  }

  function eliminarProducto(e) {
    if (e.target.classList.contains('borrar-producto')) {
      const productoId = e.target.getAttribute('data-id');
      const producto = articulosCarrito.find(prod => prod.id === productoId);

      if (producto.cantidad > 1) {
        producto.cantidad--;
      } else {
        articulosCarrito = articulosCarrito.filter(prod => prod.id !== productoId);
      }

      carritoHTML();
      sincronizarStorage();
    }
  }

  function limpiarHTML() {
    while (contenedorCarrito && contenedorCarrito.firstChild) {
      contenedorCarrito.removeChild(contenedorCarrito.firstChild);
    }
  }

  function sincronizarStorage() {
    localStorage.setItem('carrito', JSON.stringify(articulosCarrito));
  }

  // Mostrar y ocultar carrito al pasar el mouse
  const icono = document.getElementById('img-carrito');
  if (icono && carrito) {
    icono.addEventListener('mouseenter', () => {
      carrito.style.display = 'block';
    });

    carrito.addEventListener('mouseleave', () => {
      carrito.style.display = 'none';
    });
  }

});
