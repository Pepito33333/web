<?php
include("conexion.php");

$nombre = $_POST['nombre'] ?? '';

$sql = "SELECT * FROM usuarios WHERE nombre LIKE '%$nombre%'";
$resultado = mysqli_query($link, $sql);

echo "<table class='table table-bordered'>";
echo "<tr><th>ID</th><th>Nombre</th><th>Email</th><th>Estado</th></tr>";

if($resultado){
    while($row = mysqli_fetch_assoc($resultado)){
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['nombre']."</td>";
        echo "<td>".$row['email']."</td>";
        echo "<td>".$row['estado']."</td>";
        echo "</tr>";
    }
}

echo "</table>";
?>
