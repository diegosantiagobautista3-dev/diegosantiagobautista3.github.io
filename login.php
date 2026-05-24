<?php

include("conexion.php");

$usuario = $_POST['usuario'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin
WHERE usuario='$usuario'
AND password='$password'";

$resultado = mysqli_query($conexion, $sql);

if(mysqli_num_rows($resultado) > 0){

    header("Location: admin.php");

}else{

    echo "
    <script>
        alert('Usuario o contraseña incorrectos');
        window.location='login.html';
    </script>
    ";

}

?>