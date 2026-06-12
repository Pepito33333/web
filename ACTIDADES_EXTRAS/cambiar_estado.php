<?php
include("conexion.php");

$id = $_POST['id'] ?? '';

$sql = "SELECT estado FROM usuarios WHERE id='$id'";
$resultado = mysqli_query($link, $sql);

if($resultado && mysqli_num_rows($resultado) > 0){
    $row = mysqli_fetch_assoc($resultado);

    if($row['estado'] == 'activo'){
        $nuevo_estado = 'inactivo';
    }else{
        $nuevo_estado = 'activo';
    }

    $actualizar = "UPDATE usuarios SET estado='$nuevo_estado' WHERE id='$id'";

    if(mysqli_query($link, $actualizar)){
        echo "Estado cambiado a: ".$nuevo_estado;
    }else{
        echo "Error al cambiar estado";
    }
}else{
    echo "No se encontró el usuario";
}
?>
