<?php
include("conexion.php");

$nombre = $_POST['nombre'] ?? '';
$email = $_POST['email'] ?? '';

$sql = "INSERT INTO usuarios(nombre, email, estado) VALUES('$nombre', '$email', 'activo')";

if(mysqli_query($link, $sql)){
    echo "Usuario insertado correctamente";
}else{
    echo "Error al insertar usuario";
}
?>
