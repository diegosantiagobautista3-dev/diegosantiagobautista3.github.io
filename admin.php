<?php
include("conexion.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>
<link rel="stylesheet" href="css/responsive.css">
    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/responsive.css">

    <title>
        Panel Administrador
    </title>

    <style>

        body{
            font-family: Arial;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .contenedor{
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
        }

        h1{
            text-align: center;
            margin-bottom: 30px;
        }

        h2{
            margin-top: 50px;
            background: black;
            color: white;
            padding: 15px;
            border-radius: 10px;
        }

        input,
        textarea,
        select{
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid gray;
        }

        button{
            width: 100%;
            padding: 15px;
            background: black;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover{
            background: #333;
        }

        .productos-grid{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .producto{
            background: #f1f1f1;
            padding: 15px;
            border-radius: 10px;
        }

        .producto img{
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
        }

        .producto h3{
            margin-top: 15px;
        }

        .eliminar{
            display: inline-block;
            margin-top: 10px;
            background: red;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
        }

        .eliminar:hover{
            background: darkred;
        }

    </style>

</head>

<body>

<div class="contenedor">

    <h1>
        Panel Administrador
    </h1>

    <!-- FORMULARIO -->

    <form
    action="guardar_producto.php"
    method="POST"
    enctype="multipart/form-data">

        <label>
            Nombre del producto
        </label>

        <input
        type="text"
        name="nombre"
        placeholder="Nombre del producto"
        required>

        <label>
            Descripción
        </label>

        <textarea
        name="descripcion"
        placeholder="Descripción"
        rows="5"
        required></textarea>

        <label>
            Precio
        </label>

        <input
        type="number"
        name="precio"
        placeholder="Precio"
        required>

        <label>
            Imagen
        </label>

        <input
        type="file"
        name="imagen"
        required>

        <label>
            Categoría
        </label>

        <select name="categoria" required>

            <option value="">
                Selecciona una categoría
            </option>

            <option value="Gorras">
                Gorras
            </option>

            <option value="Perfumes">
                Perfumes
            </option>

            <option value="Mochilas">
                Mochilas
            </option>

        </select>

        <button type="submit">

            Agregar Producto

        </button>

    </form>

    <!-- GORRAS -->

    <h2>
        Gorras
    </h2>

    <div class="productos-grid">

    <?php

    $sql = "SELECT * FROM productos
    WHERE categoria='Gorras'";

    $resultado = mysqli_query($conexion, $sql);

    while($fila = mysqli_fetch_assoc($resultado)){

    ?>

    <div class="producto">

        <img
        src="<?php echo $fila['imagen']; ?>">

        <h3>

            <?php echo $fila['nombre']; ?>

        </h3>

        <p>

            <strong>Precio:</strong>

            $<?php echo $fila['precio']; ?>

        </p>

        <p>

            <?php echo $fila['descripcion']; ?>

        </p>

        <a

        href="eliminar_producto.php?id=<?php echo $fila['id']; ?>"

        onclick="return confirm('¿Eliminar producto?')"

        class="eliminar">

            Eliminar

        </a>

    </div>

    <?php
    }
    ?>

    </div>

    <!-- PERFUMES -->

    <h2>
        Perfumes
    </h2>

    <div class="productos-grid">

    <?php

    $sql = "SELECT * FROM productos
    WHERE categoria='Perfumes'";

    $resultado = mysqli_query($conexion, $sql);

    while($fila = mysqli_fetch_assoc($resultado)){

    ?>

    <div class="producto">

        <img
        src="<?php echo $fila['imagen']; ?>">

        <h3>

            <?php echo $fila['nombre']; ?>

        </h3>

        <p>

            <strong>Precio:</strong>

            $<?php echo $fila['precio']; ?>

        </p>

        <p>

            <?php echo $fila['descripcion']; ?>

        </p>

        <a

        href="eliminar_producto.php?id=<?php echo $fila['id']; ?>"

        onclick="return confirm('¿Eliminar producto?')"

        class="eliminar">

            Eliminar

        </a>

    </div>

    <?php
    }
    ?>

    </div>

    <!-- MOCHILAS -->

    <h2>
        Mochilas
    </h2>

    <div class="productos-grid">

    <?php

    $sql = "SELECT * FROM productos
    WHERE categoria='Mochilas'";

    $resultado = mysqli_query($conexion, $sql);

    while($fila = mysqli_fetch_assoc($resultado)){

    ?>

    <div class="producto">

        <img
        src="<?php echo $fila['imagen']; ?>">

        <h3>

            <?php echo $fila['nombre']; ?>

        </h3>

        <p>

            <strong>Precio:</strong>

            $<?php echo $fila['precio']; ?>

        </p>

        <p>

            <?php echo $fila['descripcion']; ?>

        </p>

        <a

        href="eliminar_producto.php?id=<?php echo $fila['id']; ?>"

        onclick="return confirm('¿Eliminar producto?')"

        class="eliminar">

            Eliminar

        </a>

    </div>

    <?php
    }
    ?>

    </div>

</div>

</body>
</html>