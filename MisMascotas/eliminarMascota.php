<?php
session_start();

$conexion = mysqli_connect("localhost", "root", "", "veterinaria");

$id = $_POST['id'];
$id_usuario = $_SESSION['id_usuario'];

$sql = "DELETE FROM mascotas 
        WHERE id = '$id' 
        AND id_usuario = '$id_usuario'";

if(mysqli_query($conexion, $sql)){
    echo "ok";
} else {
    echo "error";
}

mysqli_close($conexion);
?>