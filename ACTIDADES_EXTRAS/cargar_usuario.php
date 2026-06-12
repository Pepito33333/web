<?php
include("conexion.php");

$id = $_POST['id'] ?? '';

$sql = "SELECT * FROM usuarios WHERE id='$id'";
$resultado = mysqli_query($link, $sql);

if($resultado && mysqli_num_rows($resultado) > 0){
    $row = mysqli_fetch_assoc($resultado);
?>
<form>
    <div class="mb-3">
        <label class="form-label">ID</label>
        <input type="number" class="form-control" id="txtId" value="<?php echo $row['id']; ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" id="txtNombre" value="<?php echo $row['nombre']; ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" id="txtEmail" value="<?php echo $row['email']; ?>">
    </div>
    <button type="button" class="btn btn-primary" onclick="Ejercicio19R(2)">Actualizar</button>
</form>
<?php
}else{
    echo "No se encontró el usuario";
}
?>
