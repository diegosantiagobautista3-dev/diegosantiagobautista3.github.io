<?php

include("conexion.php");

$id = $_GET['id'];

$sql = "DELETE FROM productos
WHERE id='$id'";

$resultado = mysqli_query($conexion, $sql);

if($resultado){

    echo "
    <script>
        alert('Producto eliminado');
        window.location='admin.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Error al eliminar');
        window.location='admin.php';
    </script>
    ";

}

?>