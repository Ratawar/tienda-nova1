// =============================================================
// VALIDACIONES BÁSICAS CON JAVASCRIPT
// Se ejecutan antes de enviar cada formulario. PHP vuelve a validar en el servidor.
// =============================================================

// Muestra la lista de errores debajo del formulario. Devuelve true si no hay errores
function mostrarErrores(idLista, errores) {
  const lista = document.getElementById(idLista);
  lista.textContent = "";
  for (let i = 0; i < errores.length; i++) {
    const item = document.createElement("li");
    item.textContent = errores[i];
    lista.appendChild(item);
  }
  return errores.length === 0;
}

// Revisa que un valor sea un número entero entre un mínimo y un máximo
function esEnteroEntre(valor, minimo, maximo) {
  const numero = Number(valor);
  return valor !== "" && Number.isInteger(numero) && numero >= minimo && numero <= maximo;
}

// ----- Formulario de productos -----
const formProducto = document.getElementById("form-producto");
if (formProducto) {
  formProducto.addEventListener("submit", function (evento) {
    const errores = [];
    const nombre = document.getElementById("nombre").value.trim();
    const descripcion = document.getElementById("descripcion").value.trim();
    const precio = document.getElementById("precio").value;
    const stock = document.getElementById("stock").value;

    if (nombre === "") {
      errores.push("Ingresa el nombre del producto.");
    }
    if (descripcion === "") {
      errores.push("Ingresa una descripción.");
    }
    if (!esEnteroEntre(precio, 1, 99999999)) {
      errores.push("El precio debe ser un número entero mayor que 0.");
    }
    if (!esEnteroEntre(stock, 0, 100000)) {
      errores.push("El stock debe ser un número entero de 0 o más.");
    }

    // Si hay errores, el formulario no se envía
    if (!mostrarErrores("errores-producto", errores)) {
      evento.preventDefault();
    }
  });
}

// ----- Formulario de clientes -----
const formCliente = document.getElementById("form-cliente");
if (formCliente) {
  formCliente.addEventListener("submit", function (evento) {
    const errores = [];
    const nombre = document.getElementById("nombre").value.trim();
    const email = document.getElementById("email").value.trim();
    const direccion = document.getElementById("direccion").value.trim();
    const formatoEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;   // texto@texto.texto

    if (nombre === "") {
      errores.push("Ingresa el nombre del cliente.");
    }
    if (!formatoEmail.test(email)) {
      errores.push("Ingresa un email válido (por ejemplo, nombre@correo.cl).");
    }
    if (direccion === "") {
      errores.push("Ingresa la dirección.");
    }

    if (!mostrarErrores("errores-cliente", errores)) {
      evento.preventDefault();
    }
  });
}

// ----- Formulario de compras -----
const formCompra = document.getElementById("form-compra");
if (formCompra) {
  formCompra.addEventListener("submit", function (evento) {
    const errores = [];
    const cliente = document.getElementById("id_cliente").value;
    const selectProducto = document.getElementById("id_producto");
    const cantidad = document.getElementById("cantidad").value;

    if (cliente === "") {
      errores.push("Selecciona un cliente.");
    }
    if (selectProducto.value === "") {
      errores.push("Selecciona un producto.");
    } else {
      // El stock de cada producto viene en el atributo data-stock de su opción
      const stock = Number(selectProducto.options[selectProducto.selectedIndex].dataset.stock);
      if (!esEnteroEntre(cantidad, 1, stock)) {
        errores.push("La cantidad debe estar entre 1 y " + stock + " (stock disponible).");
      }
    }

    if (!mostrarErrores("errores-compra", errores)) {
      evento.preventDefault();
    }
  });
}
