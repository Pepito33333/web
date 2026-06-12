<?php
include("conexion.php");

$id = $_POST['id'] ?? '';
$nuevo_email = $_POST['nuevo_email'] ?? '';

$sql = "UPDATE usuarios SET email='$nuevo_email' WHERE id='$id'";

if(mysqli_query($link, $sql)){
    echo "Email actualizado correctamente";
}else{
    echo "Error al actualizar email";
}
?>
