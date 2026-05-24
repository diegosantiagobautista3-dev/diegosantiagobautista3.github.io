let carrito = JSON.parse(
localStorage.getItem('carrito')
) || [];

function guardarCarrito(){

localStorage.setItem(
'carrito',
JSON.stringify(carrito)
);

}

function mostrarCarrito(){

const contenedor =
document.querySelector('.items-carrito');

const totalElemento =
document.querySelector('.total-compra strong');

if(!contenedor || !totalElemento)
return;

contenedor.innerHTML = '';

let total = 0;

if(carrito.length === 0){

contenedor.innerHTML =
'<p style="color:white;text-align:center;">El carrito está vacío</p>';

totalElemento.textContent =
'$0.00';

return;

}

carrito.forEach((producto,index)=>{

const subtotal =
producto.precio * producto.cantidad;

total += subtotal;

contenedor.innerHTML += `

<div style="
background:#111;
padding:10px;
margin-bottom:10px;
border-radius:10px;
color:white;
">

<h4>${producto.nombre}</h4>

<p>Cantidad: ${producto.cantidad}</p>

<p>Precio: $${producto.precio}</p>

<p style="color:#00aaff;font-weight:bold;">

Subtotal:
$${subtotal.toFixed(2)}

</p>

<button
onclick="eliminarProducto(${index})"

style="
background:red;
color:white;
border:none;
padding:8px 12px;
border-radius:6px;
cursor:pointer;
">

Eliminar

</button>

</div>

`;

});

totalElemento.textContent =
`$${total.toFixed(2)}`;

guardarCarrito();

}

function agregarCarrito(boton){

console.log("BOTON DETECTADO");

const card =
boton.closest('.producto-card');

const nombre =
card.dataset.nombre;

const precio =
parseFloat(card.dataset.precio);

const cantidad =
parseInt(

card.querySelector(
'.cantidad-selector'
).value

);

if(cantidad <= 0){

alert(
'Selecciona una cantidad'
);

return;

}

const existente =
carrito.find(

producto =>
producto.nombre === nombre

);

if(existente){

existente.cantidad +=
cantidad;

}else{

carrito.push({

nombre,
precio,
cantidad

});

}

guardarCarrito();

mostrarCarrito();

alert(
nombre + ' agregado'
);

}

function eliminarProducto(index){

carrito.splice(index,1);

guardarCarrito();

mostrarCarrito();

}

document.addEventListener(
'DOMContentLoaded',
()=>{

console.log(
'FUNCION CARGADA'
);

mostrarCarrito();

});
const btnFinalizar =
document.querySelector(
'.btn-finalizar'
);

if(btnFinalizar){

btnFinalizar.onclick =
function(){

if(carrito.length === 0){

alert(
'Tu carrito está vacío'
);

return;

}

localStorage.setItem(

'pedidoFinal',

JSON.stringify(carrito)

);

window.location.href =
'http://localhost:8080/LEO_STORE/finalizar-compra.html';
}

}
