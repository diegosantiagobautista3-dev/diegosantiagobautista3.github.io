<?php

$conexion = mysqli_connect(
    "localhost",
    "root",
    "",
    "leo_store"
);

if(!$conexion){
    die("Error de conexión");
}

?>