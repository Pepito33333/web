<?php
include("conexion.php");

$sql = "SELECT COUNT(*) AS total FROM usuarios";
$resultado = mysqli_query($link, $sql);
$row = mysqli_fetch_assoc($resultado);

echo "Total de usuarios registrados: ".$row['total'];
?>
