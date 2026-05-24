// =========================================
// CARRITO
// =========================================

const carrito = JSON.parse(
localStorage.getItem('carrito')
) || [];

// =========================================
// ELEMENTOS
// =========================================

const entregaSelect =
document.getElementById('entrega');

const coloniaBox =
document.getElementById('colonia-box');

const formulario =
document.getElementById(
'formularioPedido'
);

// =========================================
// MOSTRAR COLONIAS
// =========================================

entregaSelect.addEventListener(
'change',
function(){

if(
entregaSelect.value ===
'Entrega a domicilio'
){

coloniaBox.style.display =
'block';

}else{

coloniaBox.style.display =
'none';

}

}
);

// =========================================
// ENVIAR FORMULARIO
// =========================================

formulario.addEventListener(
'submit',
function(e){

e.preventDefault();

// =====================================
// DATOS
// =====================================

const nombre =
document.getElementById('nombre').value;

const telefono =
document.getElementById('telefono').value;

const correo =
document.getElementById('correo').value;

const entrega =
document.getElementById('entrega').value;

const colonia =
document.getElementById('colonia').value;

const direccion =
document.getElementById('direccion').value;

const pago =
document.getElementById('pago').value;

const notas =
document.getElementById('notas').value;

// =====================================
// PRODUCTOS
// =====================================

let productosTexto = '';

let total = 0;

carrito.forEach(producto => {

const subtotal =
producto.precio * producto.cantidad;

total += subtotal;

productosTexto +=

`📦 Producto: ${producto.nombre}

Cantidad: ${producto.cantidad}

Precio: $${producto.precio}

Subtotal: $${subtotal.toFixed(2)}

----------------------------

`;

});

// =====================================
// MENSAJE
// =====================================

const mensaje =

`🛒 PEDIDO LEO STORE

👤 Nombre:
${nombre}

📞 Teléfono:
${telefono}

📧 Correo:
${correo}

🚚 Tipo de entrega:
${entrega}

📍 Colonia:
${colonia}

🏠 Dirección:
${direccion}

💳 Método de pago:
${pago}

📝 Notas:
${notas}

============================

${productosTexto}

💰 TOTAL DEL PEDIDO:
$${total.toFixed(2)}

`;

// =====================================
// ABRIR GMAIL
// =====================================

const gmailURL =

`https://mail.google.com/mail/?view=cm&fs=1&to=leostorebarbercaps@gmail.com&su=Nuevo Pedido LeoStore&body=${encodeURIComponent(mensaje)}`;

window.open(
gmailURL,
'_blank'
);

// =====================================
// LIMPIAR CARRITO
// =====================================

localStorage.removeItem(
'carrito'
);

alert(
'Pedido preparado correctamente'
);

}
);