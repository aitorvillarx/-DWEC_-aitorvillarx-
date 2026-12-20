// Cada validación tiene su propia función para poder utilizarla por separado.
const valor = (id) => document.getElementById(id).value.trim();

function validarNombre() {
    return valor('nombre') !== '';
}

function validarPrimerApellido() {
    return valor('apellido1') !== '';
}

function validarFechaNacimiento() {
    const texto = valor('nacimiento');
    const partes = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(texto);
    if (!partes) return false;

    const dia = Number(partes[1]);
    const mes = Number(partes[2]);
    const anio = Number(partes[3]);
    const fecha = new Date(anio, mes - 1, dia);

    // Comprobamos que la fecha existe realmente (por ejemplo, no 31/02).
    if (fecha.getFullYear() !== anio || fecha.getMonth() !== mes - 1 || fecha.getDate() !== dia) {
        return false;
    }

    // Se calcula la mayoría de edad a partir del día actual, sin fechas fijas.
    const hoy = new Date();
    const limite = new Date(hoy.getFullYear() - 18, hoy.getMonth(), hoy.getDate());
    return fecha <= limite;
}

function validarDocumento() {
    const tipo = valor('tipo');
    const documento = valor('documento').toUpperCase();
    const letras = 'TRWAGMYFPDXBNJZSQVHLCKE';
    let numero;

    if (tipo === 'DNI' && /^\d{8}[A-Z]$/.test(documento)) {
        numero = Number(documento.slice(0, 8));
    } else if (tipo === 'NIE' && /^[XYZ]\d{7}[A-Z]$/.test(documento)) {
        const inicial = { X: '0', Y: '1', Z: '2' };
        numero = Number(inicial[documento[0]] + documento.slice(1, 8));
    } else {
        return false;
    }
    // Además del formato, comprobamos la letra del DNI/NIE.
    return documento[8] === letras[numero % 23];
}

function validarSoporte() {
    return valor('soporte') !== '';
}

function validarContrasena() {
    const clave = document.getElementById('contrasena').value;
    return clave.length > 12 && /\d/.test(clave) && /[!@#%^&*]/.test(clave);
}

function validarRepetirContrasena() {
    const repetida = document.getElementById('repetirContrasena').value;
    return repetida !== '' && repetida === document.getElementById('contrasena').value;
}

function validarCorreo() {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(valor('correo'));
}

function validarRepetirCorreo() {
    return valor('repetirCorreo') !== '' && valor('repetirCorreo') === valor('correo');
}

function validarTelefono() {
    const telefono = valor('telefono');
    return /^(?:[6789]\d{8,}|\+\d{9,})$/.test(telefono);
}

function validarDeclaracion() {
    return document.getElementById('declaracion').checked;
}

function validarConsentimiento() {
    return document.getElementById('consentimiento').checked;
}

// Revisamos todos los campos y mostramos los errores correspondientes.
function validarFormulario() {
    const errores = [];
    if (!validarNombre()) errores.push('Debe rellenar el campo "Nombre".');
    if (!validarPrimerApellido()) errores.push('Debe rellenar el campo "primer apellido".');
    if (!validarFechaNacimiento()) errores.push('La fecha de nacimiento debe ser válida, tener formato dd/mm/aaaa y corresponder a una persona mayor de edad.');
    if (!validarDocumento()) errores.push('El documento debe ser un DNI o NIE válido y coincidir con el tipo seleccionado.');
    if (!validarSoporte()) errores.push('El campo "Número de soporte/IDESP/IXESP" es obligatorio.');
    if (!validarContrasena()) errores.push('La contraseña debe tener más de 12 caracteres, al menos un número y uno de estos símbolos: !@#%^&*.');
    if (!validarRepetirContrasena()) errores.push('Debe repetir la contraseña y ambas contraseñas deben coincidir.');
    if (!validarCorreo()) errores.push('Debe introducir una dirección de correo electrónico válida.');
    if (!validarRepetirCorreo()) errores.push('Debe repetir el correo electrónico y ambos correos deben coincidir.');
    if (!validarTelefono()) errores.push('El teléfono debe tener al menos 9 dígitos y empezar por 6, 7, 8, 9 o +.');
    if (!validarDeclaracion()) errores.push('Debe aceptar la declaración de veracidad de los datos.');
    if (!validarConsentimiento()) errores.push('Debe dar su consentimiento al tratamiento de sus datos personales.');
    return errores;
}

// El formulario solo continúa si no hay errores y la persona confirma.
document.getElementById('formulario').addEventListener('submit', function (evento) {
    evento.preventDefault();
    const errores = validarFormulario();
    const cajaErrores = document.getElementById('errores');
    cajaErrores.replaceChildren();

    if (errores.length > 0) {
        const titulo = document.createElement('h2');
        titulo.textContent = 'Errores';
        const lista = document.createElement('ul');
        errores.forEach(function (mensaje) {
            const elemento = document.createElement('li');
            elemento.textContent = mensaje;
            lista.appendChild(elemento);
        });
        cajaErrores.append(titulo, lista);
        cajaErrores.scrollIntoView();
        return;
    }

    if (confirm('¿Confirmas que quieres enviar el formulario?')) {
        alert('Formulario validado y confirmado.');
        // La conexión con el servidor corresponde al otro equipo.
    }
});
