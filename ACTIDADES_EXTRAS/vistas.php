<?php
include("conexion.php");

$frm = $_POST['frm'] ?? '';

switch ($frm) {
    case 'Ejercicio1': 
        ejercicio1();
         break;
    case 'Ejercicio2': 
        ejercicio2(); 
        break;
    case 'Ejercicio3': 
        ejercicio3();
        break;
    case 'Ejercicio4': 
        ejercicio4(); 
        break;
    case 'Ejercicio5': 
        ejercicio5(); 
        break;
    case 'Ejercicio6': 
        ejercicio6(); 
        break;
    case 'Ejercicio7': 
        ejercicio7(); 
        break;
    case 'Ejercicio8': 
        ejercicio8(); 
        break;
    case 'Ejercicio9': 
        ejercicio9(); 
        break;
    case 'Ejercicio10': 
        ejercicio10(); 
        break;
    case 'Ejercicio11': 
        ejercicio11(); 
        break;
    case 'Ejercicio12':
        ejercicio12(); 
        break;
    case 'Ejercicio13': 
        ejercicio13(); 
        break;
    case 'Ejercicio14': 
        ejercicio14(); 
        break;
    case 'Ejercicio15': 
        ejercicio15(); 
        break;
    case 'Ejercicio16': 
        ejercicio16(); 
        break;
    case 'Ejercicio17': 
        ejercicio17(); 
        break;
    case 'Ejercicio18': 
        ejercicio18(); 
        break;
    case 'Ejercicio19': 
        ejercicio19(); 
        break;
    case 'Ejercicio20': 
        ejercicio20(); 
        break;
    case 'Ejercicio21': 
        ejercicio21(); 
        break;
    case 'Ejercicio22': 
        ejercicio22(); 
        break;

    case 'Ejercicio6R': 
        ejercicio6R(); 
        break;
    case 'Ejercicio8R': 
        ejercicio8R(); 
        break;
    case 'Ejercicio9R': 
        ejercicio9R(); 
        break;
    case 'Ejercicio10R': 
        ejercicio10R(); 
        break;
    case 'Ejercicio11R':
         ejercicio11R();
          break;
    case 'Ejercicio12R': 
        ejercicio12R(); 
        break;
    case 'Ejercicio13R': 
        ejercicio13R(); 
        break;
    case 'Ejercicio14R': 
        ejercicio14R(); 
        break;
    case 'Ejercicio15R': 
        ejercicio15R(); 
        break;
    case 'Ejercicio16R': 
        ejercicio16R(); 
        break;
    case 'Ejercicio17R': 
        ejercicio17R(); 
        break;
    case 'Ejercicio18R': 
        ejercicio18R(); 
        break;
    case 'Ejercicio19Cargar': 
        ejercicio19Cargar(); 
        break;
    case 'Ejercicio19R': 
        ejercicio19R(); 
        break;
    case 'Ejercicio20R': 
        ejercicio20R(); 
        break;
    case 'Ejercicio21R': 
        ejercicio21R(); 
        break;
    case 'Ejercicio21Eliminar': 
        ejercicio21Eliminar();
         break;
    case 'Ejercicio22R': 
        ejercicio22R(); 
        break;
}

function ejercicio1(){
?>
<h3 class="text-center mb-4">Ejercicio 1</h3>
<div class="text-center mt-4">
    <a href="javascript:Ejercicio1R(2,'boton1')" class="btn btn-link text-success">Opcion 1</a>
    <a href="javascript:Ejercicio1R(3,'boton2')" class="btn btn-link text-primary">Opcion 2</a>
    <a href="javascript:Ejercicio1R(4,'boton3')" class="btnbtn-link text-danger">Opcion 3</a>
</div>

<div id="Contenedor1" class="text-center mt-4"></div>
<div id="Contenedor2" class="text-center mt-4"></div>
<div id="Contenedor3" class="text-center mt-4"></div>
<?php
}

function ejercicio2(){
?>
<h3 class="text-center mb-4">Ejercicio 2</h3>

<form>
    <div class="mb-3">
        <label>Ingrese el valor:</label>
        <input type="text" class="form-control" id="txtBusqueda" name="txtBusqueda">
    </div>

    <div class="d-grid">
        <button type="button" class="btn btn-primary" onclick="Ejercicio2()">Mostrar alert</button>
    </div>
</form>
<?php
}

function ejercicio3(){
?>
<h3 class="text-center mb-4">REGISTRO DE PERSONA</h3>

<form id="frmPersona">
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text"
               class="form-control"
               id="txtNombre"
               name="txtNombre">
    </div>

    <div class="mb-3">
        <label class="form-label">Edad</label>
        <input type="number"
               class="form-control"
               id="txtEdad"
               name="txtEdad">
    </div>

    <div class="d-grid">
        <button type="button"
                class="btn btn-primary"
                onclick="Ejercicio3R(2)">
            Guardar
        </button>
    </div>
</form>

<div id="Contenedor1" class="mt-3"></div>
<?php
}


function ejercicio4(){
?>
<div class="col-md-6">

    <h3 class="text-center mb-4">
        Registro de Persona
    </h3>
<form id="frmPersona" method="POST" action="Ejercicio4.php">
        <!-- Nombre -->
        <div class="mb-3">
            <label for="txtNombre" class="form-label">
                Nombre
            </label>
            <input type="text"
                   class="form-control"
                   id="txtNombre"
                   name="txtNombre"
                   placeholder="Ingrese su nombre"
                   required>
        </div>
        <!-- Edad -->
        <div class="mb-3">
            <label for="txtEdad" class="form-label">
                Edad
            </label>

            <input type="number"
                   class="form-control"
                   id="txtEdad"
                   name="txtEdad"
                   min="1"
                   max="120"
                   placeholder="Ingrese su edad"
                   required>
        </div>
        <!-- Botón -->
        <div class="d-grid">
            <button type="submit"
                    class="btn btn-primary"
                    id="btnGuardar">
                Guardar
            </button>
        </div>

    </form>
</div>
<?php
}
function ejercicio5(){
?>
<div class="col-md-6">

    <h3 class="text-center mb-4">
        Registro de Persona GET
    </h3>

    <form id="frmPersonaGet" method="GET" action="Ejercicio5.php">

        <!-- Nombre -->
        <div class="mb-3">
            <label for="txtNombre" class="form-label">
                Nombre
            </label>

            <input type="text"
                   class="form-control"
                   id="txtNombre"
                   name="txtNombre"
                   placeholder="Ingrese su nombre"
                   required>
        </div>

        <!-- Edad -->
        <div class="mb-3">
            <label for="txtEdad" class="form-label">
                Edad
            </label>

            <input type="number"
                   class="form-control"
                   id="txtEdad"
                   name="txtEdad"
                   min="1"
                   max="120"
                   placeholder="Ingrese su edad"
                   required>
        </div>

        <!-- Botón -->
        <div class="d-grid">
            <button type="submit"
                    class="btn btn-primary"
                    id="btnGuardar">
                Guardar
            </button>
        </div>

    </form>

</div>
<?php
}

function ejercicio6(){
?>
<div class="col-md-6">

    <h3 class="text-center mb-4">
        Insertar Alumno
    </h3>

    <form id="frmAlumno" method="POST" action="Ejercicio6.php">

        <div class="d-grid">
            <button type="submit"
                    class="btn btn-primary"
                    id="btnGuardar">
                Insertar alumno fijo
            </button>
        </div>

    </form>

</div>
<?php
}

function ejercicio6R(){
    global $link;
    $sql = "INSERT INTO alumnos(nombre, edad) VALUES('Juan', 20)";
    if(mysqli_query($link, $sql)){
        echo "Alumno insertado correctamente";
    }else{
        echo "Error al insertar alumno";
    }
}

function ejercicio7(){
    global $link;
    $sql = "SELECT * FROM productos";
    $resultado = mysqli_query($link, $sql);
?>
<h3 class="text-center mb-4">Ejercicio 7</h3>
<table class="table w-auto">
        <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Existencia</th>
    </tr>
<?php
    if($resultado){
        while($row = mysqli_fetch_assoc($resultado)){
            echo "<tr>";
            echo "<td>".$row['id']."</td>";
            echo "<td>".$row['nombre']."</td>";
            echo "<td>".$row['precio']."</td>";
            echo "<td>".$row['existencia']."</td>";
            echo "</tr>";
        }
    }
?>
</table>
<?php
}

function ejercicio8(){
?>
<h3 class="text-center mb-4">Ejercicio 8</h3>
<form id="frmUsuario">
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" id="txtNombre" name="txtNombre">
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" id="txtEmail" name="txtEmail">
    </div>
    <div class="d-grid">
        <button type="button" class="btn btn-primary" onclick="Ejercicio8R(2)">Guardar</button>
    </div>
</form>
<div id="Contenedor1" class="mt-3"></div>
<?php
}

function ejercicio8R(){
    global $link;
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $sql = "INSERT INTO usuarios(nombre, email, estado) VALUES('$nombre', '$email', 'activo')";
    if(mysqli_query($link, $sql)){
        echo "Usuario insertado correctamente";
    }else{
        echo "Error al insertar usuario";
    }
}

function ejercicio9(){
?>
<h3 class="text-center mb-4">Ejercicio 9</h3>
<form>
    <div class="mb-3">
        <label class="form-label">ID</label>
        <input type="number" class="form-control" id="txtId">
    </div>
    <div class="mb-3">
        <label class="form-label">Nuevo email</label>
        <input type="email" class="form-control" id="txtNuevoEmail">
    </div>
    <button type="button" class="btn btn-primary" onclick="Ejercicio9R(2)">Actualizar</button>
</form>
<div id="Contenedor1" class="mt-3"></div>
<?php
}

function ejercicio9R(){
    global $link;
    $id = $_POST['id'] ?? '';
    $nuevo_email = $_POST['nuevo_email'] ?? '';
    $sql = "UPDATE usuarios SET email='$nuevo_email' WHERE id='$id'";
    if(mysqli_query($link, $sql)){
        echo "Email actualizado correctamente";
    }else{
        echo "Error al actualizar";
    }
}

function ejercicio10(){
?>
<h3 class="text-center mb-4">Ejercicio 10</h3>
<form>
    <div class="mb-3">
        <label class="form-label">ID</label>
        <input type="number" class="form-control" id="txtId">
    </div>
    <button type="button" class="btn btn-danger" onclick="Ejercicio10R(2)">Eliminar</button>
</form>
<div id="Contenedor1" class="mt-3"></div>
<?php
}

function ejercicio10R(){
    global $link;
    $id = $_POST['id'] ?? '';
    $sql = "DELETE FROM usuarios WHERE id='$id'";
    if(mysqli_query($link, $sql)){
        echo "Usuario eliminado correctamente";
    }else{
        echo "Error al eliminar";
    }
}

function ejercicio11(){
?>
<h3 class="text-center mb-4">Ejercicio 11</h3>
<form>
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" id="txtNombre">
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" id="txtEmail">
    </div>
    <button type="button" class="btn btn-primary" onclick="Ejercicio11R(2)">Guardar</button>
</form>
<div id="Contenedor1" class="mt-3"></div>
<?php
}

function ejercicio11R(){
    ejercicio8R();
}

function ejercicio12(){
?>
<h3 class="text-center mb-4">Ejercicio 12</h3>
<form>
    <div class="mb-3">
        <label class="form-label">Nombre del producto</label>
        <input type="text" class="form-control" id="txtNombre">
    </div>
    <div class="mb-3">
        <label class="form-label">Precio</label>
        <input type="number" class="form-control" id="txtPrecio">
    </div>
    <div class="mb-3">
        <label class="form-label">Existencia</label>
        <input type="number" class="form-control" id="txtExistencia">
    </div>
    <button type="button" class="btn btn-primary" onclick="Ejercicio12R(2)">Guardar producto</button>
</form>
<div id="Contenedor1" class="mt-3"></div>
<?php
}

function ejercicio12R(){
    global $link;
    $nombre = $_POST['nombre'] ?? '';
    $precio = $_POST['precio'] ?? '';
    $existencia = $_POST['existencia'] ?? '';
    $sql = "INSERT INTO productos(nombre, precio, existencia) VALUES('$nombre', '$precio', '$existencia')";
    if(mysqli_query($link, $sql)){
        echo "Producto insertado correctamente";
    }else{
        echo "Error al insertar producto";
    }
}

function ejercicio13(){
?>
<h3 class="text-center mb-4">Ejercicio 13</h3>
<button type="button" class="btn btn-primary" onclick="Ejercicio13R(2)">Mostrar usuarios</button>
<div id="Contenedor1" class="mt-3"></div>
<?php
}

function ejercicio13R(){
    global $link;
    $sql = "SELECT * FROM usuarios";
    $resultado = mysqli_query($link, $sql);
    echo "<table class='table table-bordered'>";
    echo "<tr><th>ID</th><th>Nombre</th><th>Email</th><th>Estado</th></tr>";
    if($resultado){
        while($row = mysqli_fetch_assoc($resultado)){
            echo "<tr><td>".$row['id']."</td><td>".$row['nombre']."</td><td>".$row['email']."</td><td>".$row['estado']."</td></tr>";
        }
    }
    echo "</table>";
}

function ejercicio14(){
?>
<h3 class="text-center mb-4">Ejercicio 14</h3>
<form>
    <div class="mb-3">
        <label class="form-label">Buscar por nombre</label>
        <input type="text" class="form-control" id="txtNombre">
    </div>
    <button type="button" class="btn btn-primary" onclick="Ejercicio14R(2)">Buscar</button>
</form>
<div id="Contenedor1" class="mt-3"></div>
<?php
}

function ejercicio14R(){
    global $link;
    $nombre = $_POST['nombre'] ?? '';
    $sql = "SELECT * FROM usuarios WHERE nombre LIKE '%$nombre%'";
    $resultado = mysqli_query($link, $sql);
    echo "<table class='table table-bordered'>";
    echo "<tr><th>ID</th><th>Nombre</th><th>Email</th><th>Estado</th></tr>";
    if($resultado){
        while($row = mysqli_fetch_assoc($resultado)){
            echo "<tr><td>".$row['id']."</td><td>".$row['nombre']."</td><td>".$row['email']."</td><td>".$row['estado']."</td></tr>";
        }
    }
    echo "</table>";
}

function ejercicio15(){
?>
<h3 class="text-center mb-4">Ejercicio 15</h3>
<button type="button" class="btn btn-primary" onclick="Ejercicio15R(2)">Contar registros</button>
<div id="Contenedor1" class="mt-3"></div>
<?php
}

function ejercicio15R(){
    global $link;
    $sql = "SELECT COUNT(*) AS total FROM usuarios";
    $resultado = mysqli_query($link, $sql);
    $row = mysqli_fetch_assoc($resultado);
    echo "Total de usuarios registrados: ".$row['total'];
}

function ejercicio16(){
?>
<h3 class="text-center mb-4">Ejercicio 16</h3>
<form>
    <div class="mb-3">
        <label class="form-label">ID</label>
        <input type="number" class="form-control" id="txtId">
    </div>
    <div class="mb-3">
        <label class="form-label">Nuevo email</label>
        <input type="email" class="form-control" id="txtNuevoEmail">
    </div>
    <button type="button" class="btn btn-primary" onclick="Ejercicio16R(2)">Actualizar email</button>
</form>
<div id="Contenedor1" class="mt-3"></div>
<?php
}

function ejercicio16R(){
    ejercicio9R();
}

function ejercicio17(){

}



function ejercicio18(){
?>
<h3 class="text-center mb-4">Ejercicio 18</h3>
<form>
    <div class="mb-3">
        <label class="form-label">ID</label>
        <input type="number" class="form-control" id="txtId">
    </div>
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" id="txtNombre">
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" id="txtEmail">
    </div>
    <button type="button" class="btn btn-primary" onclick="Ejercicio18R(2)">Actualizar</button>
</form>
<div id="Contenedor1" class="mt-3"></div>
<?php
}

function ejercicio18R(){
    global $link;
    $id = $_POST['id'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $sql = "UPDATE usuarios SET nombre='$nombre', email='$email' WHERE id='$id'";
    if(mysqli_query($link, $sql)){
        echo "Usuario actualizado correctamente";
    }else{
        echo "Error al actualizar usuario";
    }
}

function ejercicio19(){

}



function ejercicio20(){

}


function ejercicio21(){
?>
<h3 class="text-center mb-4">Ejercicio 21</h3>
<button type="button" class="btn btn-primary" onclick="Ejercicio21R(2)">Mostrar materias</button>
<div id="Contenedor1" class="mt-3"></div>
<?php
}

function ejercicio21R(){
    global $link;
    $sql = "SELECT * FROM materias";
    $resultado = mysqli_query($link, $sql);
    echo "<table class='table table-bordered'>";
    echo "<tr><th>Clave</th><th>Nombre de materia</th><th>Eliminar</th></tr>";
    if($resultado){
        while($row = mysqli_fetch_assoc($resultado)){
            echo "<tr>";
            echo "<td>".$row['clave']."</td>";
            echo "<td>".$row['nombre_materia']."</td>";
            echo "<td><button class='btn btn-danger btn-sm' onclick='Ejercicio21Eliminar(2, \"".$row['clave']."\")'>Eliminar</button></td>";
            echo "</tr>";
        }
    }
    echo "</table>";
}

function ejercicio21Eliminar(){
    global $link;
    $clave = $_POST['clave'] ?? '';
    $sql = "DELETE FROM materias WHERE clave='$clave'";
    if(mysqli_query($link, $sql)){
        ejercicio21R();
    }else{
        echo "Error al eliminar materia";
    }
}

function ejercicio22(){

}
