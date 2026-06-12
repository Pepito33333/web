<?php 

include ('conexion.php');
$nombre_$POST['nombre'];
$email_$POST['email'];

$sql="INSERT  INTO usuarios  (nombre , imail) VALUES ('$nombre ','$imail')";
if (mysqli_query($link,$sql)){
echo "Registro guardado correctamente ";

} else {

echo "Error: " . $Sql ."<br> " .mysql_error($link);

}

?>
