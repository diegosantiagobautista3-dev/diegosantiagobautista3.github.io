<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$precio = $_POST['precio'];
$categoria = $_POST['categoria'];

$imagen = $_FILES['imagen']['name'];

$tmp = $_FILES['imagen']['tmp_name'];

$ruta = "uploads/" . time() . "_" . $imagen;

/* VERIFICAR SI EXISTE uploads */

if(!file_exists("uploads")){

    mkdir("uploads", 0777, true);

}

/* SUBIR IMAGEN */

if(move_uploaded_file($tmp, $ruta)){

    $sql = "INSERT INTO productos
    (nombre, descripcion, precio, imagen, categoria, stock)

    VALUES

    ('$nombre',
    '$descripcion',
    '$precio',
    '$ruta',
    '$categoria',
    10)";

    $resultado = mysqli_query($conexion, $sql);

    if($resultado){

        echo "

        <script>

        alert('Producto agregado correctamente');

        window.location='admin.php';

        </script>

        ";

    }else{

        echo "

        <script>

        alert('Error al guardar en MySQL');

        window.location='admin.php';

        </script>

        ";

    }

}else{

    echo "

    <script>

    alert('Error al subir imagen');

    window.location='admin.php';

    </script>

    ";

}

?>