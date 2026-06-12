<?php
$servidor='localhost:3306';
$usuario='root';
$bd='actividadextra';
$password='';
$link = mysqli_connect($servidor, $usuario, $password, $bd);
if (!$link) {
    die('No se pudo conectar: ' . mysqli_connect_error());
}
?>
