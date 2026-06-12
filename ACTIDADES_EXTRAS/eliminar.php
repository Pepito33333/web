<?php
include("conexion.php");

$id = $_POST['id'] ?? '';
$nombre = $_POST['nombre'] ?? '';

if($id != ''){
    $sql = "DELETE FROM usuarios WHERE id='$id'";
}else{
    $sql = "DELETE FROM usuarios WHERE nombre='$nombre'";
}

if(mysqli_query($link, $sql)){
    echo "Registro eliminado correctamente";
}else{
    echo "Error al eliminar registro";
}
?>
