<?php
include("conexion.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Todos los Perfumes - LeoStore
</title>

<link rel="stylesheet" href="css/styles.css">
<link rel="stylesheet" href="css/animations.css">
<link rel="stylesheet" href="css/productos.css">
<link rel="stylesheet" href="css/responsive.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link rel="preconnect"
href="https://fonts.googleapis.com">

<link rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin>

</head>

<body>

<!-- FONDO -->

<div class="bg-animation">

<div class="bg-circle c1"></div>
<div class="bg-circle c2"></div>
<div class="bg-circle c3"></div>
<div class="bg-circle c4"></div>

</div>

<!-- WHATSAPP -->

<a
href="https://wa.me/5549375429?text=👋%20Hola%20BarberCaps!"
class="whatsapp-float"
target="_blank">

<i class="fab fa-comments"></i>

<span>Chat</span>

</a>

<!-- NAVBAR -->

<nav class="hero-navbar">

<div class="nav-logo">

<a href="inicio.html">

<img src="LOGO.jpeg" alt="Logo">

</a>

<div class="logo-texto">

<h2>

LEO <span>STORE</span>

</h2>

<h4>

TODOS LOS PERFUMES

</h4>

<a href="index.html"
class="volver-inicio">

← Volver al Inicio

</a>

</div>

</div>

<!-- BUSCADOR -->

<div class="buscador-box">

<input
type="text"
id="buscadorProductos"
placeholder="Buscar productos..."
maxlength="25">

</div>

<!-- LINKS -->

<div class="nav-links">

<a href="cita.html">

Citas

</a>

<a href="gorras.php">

Gorras

</a>

<a href="mochilas.php">

Mochilas

</a>

</div>

</nav>

<!-- PRODUCTOS -->

<main

style="
padding:20px;
display:flex;
gap:20px;
flex-wrap:wrap;
justify-content:center;
background:#222;
min-height:80vh;
">

<?php

$sql = "SELECT * FROM productos
WHERE categoria='Perfumes'";

$resultado =
mysqli_query($conexion,$sql);

while($fila =
mysqli_fetch_assoc($resultado)){

?>

<!-- CARD PRODUCTO -->

<div

class="producto-card"

data-nombre="<?php echo $fila['nombre']; ?>"

data-precio="<?php echo $fila['precio']; ?>"

style="
width:220px;
background:#111;
border-radius:10px;
text-align:center;
padding:15px;
box-shadow:0 0 10px rgba(0,0,0,.5);
">

<img

src="<?php echo $fila['imagen']; ?>"

alt="<?php echo $fila['nombre']; ?>"

style="
width:100%;
height:300px;
object-fit:cover;
border-radius:8px;
">

<h3
style="
color:#fff;
margin:10px 0;
font-size:22px;
">

<?php echo $fila['nombre']; ?>

</h3>

<p
style="
color:#8a8a8a;
font-size:0.82rem;
line-height:1.4;
margin-bottom:10px;
">

<?php echo $fila['descripcion']; ?>

</p>

<p
style="
color:#00aaff;
font-weight:900;
font-size:1.3rem;
">

$<?php echo $fila['precio']; ?>

</p>

<label style="color:#fff;">

Cantidad:

</label>

<select

class="cantidad-selector"

style="
margin:10px 0 15px 0;
padding:5px;
font-weight:bold;
border-radius:5px;
width:100%;
height:55px;
font-size:22px;
">

<option value="0">0</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>

</select>

<!-- BOTON -->

<button

type="button"

onclick="agregarCarrito(this)"

class="btn btn-rojo agregar-carrito"

style="
width:100%;
font-weight:900;
cursor:pointer;
padding:14px 0;
border-radius:8px;
border:none;
">

Agregar al carrito

</button>

</div>

<?php
}
?>

<!-- CARRITO -->

<section class="carrito-compras">

<h2>

Carrito de Compras

</h2>

<div class="items-carrito"></div>

<div class="total-compra">

<span>Total:</span>

<strong>$0.00</strong>

</div>

<button

type="button"

class="btn btn-rojo btn-finalizar">

FINALIZAR COMPRA

</button>

</section>

</main>

<!-- JS -->

<script src="./js/carrito.js"></script>
<script src="./js/buscador.js"></script>
<script src="./js/particulas.js"></script>

<script>

console.log(
'Perfumes PHP funcionando correctamente'
);

</script>

</body>
</html>