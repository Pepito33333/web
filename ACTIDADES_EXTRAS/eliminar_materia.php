<?php
include("conexion.php");

$clave = $_POST['clave'] ?? '';

$sql = "DELETE FROM materias WHERE clave='$clave'";

if(mysqli_query($link, $sql)){
    echo "Materia eliminada correctamente";
}else{
    echo "Error al eliminar materia";
}
?>
