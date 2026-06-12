<?php
include("conexion.php");

$nombre = $_POST['nombre'] ?? '';
$precio = $_POST['precio'] ?? '';
$existencia = $_POST['existencia'] ?? '';

$sql = "INSERT INTO productos(nombre, precio, existencia) VALUES('$nombre', '$precio', '$existencia')";

if(mysqli_query($link, $sql)){
    echo "Producto insertado correctamente";
}else{
    echo "Error al insertar producto";
}
?>
