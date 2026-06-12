<?php

include("conexion.php");

$consulta = "INSERT INTO alumnos (nombre, edad)
              VALUES ('Juan', 20)";

if(mysqli_query($link, $consulta)){
    echo "Registro agregado correctamente";
}else{
    echo "Error al insertar";
}

?>