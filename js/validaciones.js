// Validación de formularios
function validarFormularioProducto(form) {
    let isValid = true;
    const precio = form.querySelector('[name="precio"]');
    const stock = form.querySelector('[name="stock"]');
    const categoria = form.querySelector('[name="categoria"]');

    // Validar precio
    if (precio) {
        if (isNaN(precio.value) || parseFloat(precio.value) < 0) {
            mostrarError(precio, 'El precio debe ser un número positivo');
            isValid = false;
        } else {
            limpiarError(precio);
        }
    }

    // Validar stock
    if (stock) {
        if (isNaN(stock.value) || parseInt(stock.value) < 0) {
            mostrarError(stock, 'El stock debe ser un número entero positivo');
            isValid = false;
        } else {
            limpiarError(stock);
        }
    }

    // Validar categoría
    if (categoria && categoria.value.trim() === '') {
        mostrarError(categoria, 'La categoría es obligatoria');
        isValid = false;
    } else if (categoria) {
        limpiarError(categoria);
    }

    return isValid;
}

function validarFormularioProveedor(form) {
    let isValid = true;
    const nombre = form.querySelector('[name="nombre"]');
    const contacto = form.querySelector('[name="contacto"]');
    const direccion = form.querySelector('[name="direccion"]');

    // Validar nombre
    if (nombre && nombre.value.trim() === '') {
        mostrarError(nombre, 'El nombre es obligatorio');
        isValid = false;
    } else if (nombre) {
        limpiarError(nombre);
    }

    // Validar contacto
    if (contacto && contacto.value.trim() === '') {
        mostrarError(contacto, 'El contacto es obligatorio');
        isValid = false;
    } else if (contacto) {
        limpiarError(contacto);
    }

    // Validar dirección
    if (direccion && direccion.value.trim() === '') {
        mostrarError(direccion, 'La dirección es obligatoria');
        isValid = false;
    } else if (direccion) {
        limpiarError(direccion);
    }

    return isValid;
}

function validarFormularioContacto(form) {
    let isValid = true;
    const nombre = form.querySelector('[name="nombre"]');
    const email = form.querySelector('[name="email"]');
    const mensaje = form.querySelector('[name="mensaje"]');

    // Validar nombre
    if (nombre && nombre.value.trim() === '') {
        mostrarError(nombre, 'El nombre es obligatorio');
        isValid = false;
    } else if (nombre) {
        limpiarError(nombre);
    }

    // Validar email
    if (email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email.value)) {
            mostrarError(email, 'Ingrese un email válido');
            isValid = false;
        } else {
            limpiarError(email);
        }
    }

    // Validar mensaje
    if (mensaje && mensaje.value.trim() === '') {
        mostrarError(mensaje, 'El mensaje es obligatorio');
        isValid = false;
    } else if (mensaje) {
        limpiarError(mensaje);
    }

    return isValid;
}

// Funciones auxiliares
function mostrarError(elemento, mensaje) {
    const errorDiv = elemento.parentElement.querySelector('.invalid-feedback') || 
                    crearElementoError();
    errorDiv.textContent = mensaje;
    elemento.classList.add('is-invalid');
    if (!elemento.parentElement.querySelector('.invalid-feedback')) {
        elemento.parentElement.appendChild(errorDiv);
    }
}

function limpiarError(elemento) {
    elemento.classList.remove('is-invalid');
    elemento.classList.add('is-valid');
}

function crearElementoError() {
    const div = document.createElement('div');
    div.className = 'invalid-feedback';
    return div;
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    // Validación de formulario de productos
    const formProducto = document.querySelector('form[data-tipo="producto"]');
    if (formProducto) {
        formProducto.addEventListener('submit', function(e) {
            if (!validarFormularioProducto(this)) {
                e.preventDefault();
            }
        });
    }

    // Validación de formulario de proveedores
    const formProveedor = document.querySelector('form[data-tipo="proveedor"]');
    if (formProveedor) {
        formProveedor.addEventListener('submit', function(e) {
            if (!validarFormularioProveedor(this)) {
                e.preventDefault();
            }
        });
    }

    // Validación de formulario de contacto
    const formContacto = document.querySelector('form[data-tipo="contacto"]');
    if (formContacto) {
        formContacto.addEventListener('submit', function(e) {
            if (!validarFormularioContacto(this)) {
                e.preventDefault();
            }
        });
    }
});