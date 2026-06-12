<?php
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

    case 'Ejercicio8':
        ejercicio8();
        break;

    case 'Ejercicio12':
        ejercicio12();
        break;
}

function ejercicio1(){
?>
<div class="text-center mt-4">

    <a href="#" id="lnkNuevo" class="btn btn-link text-success">
        Opcion 1
    </a>

    <a href="#" id="lnkGuardar" class="btn btn-link text-primary">
         Opcion 2
    </a>

    <a href="#" id="lnkCancelar" class="btn btn-link text-danger">
         Opcion 3
    </a>

</div>
<?php
}

function ejercicio2(){
?>
<h3 class="text-center mb-4">
    Ejercicio 2
</h3>

<form>

    <div class="mb-3">
        <label class="form-label">
            Ingrese el valor:
        </label>

        <input type="text"
               class="form-control"
               id="txtBusqueda"
               >
    </div>

    <div class="d-grid">
        <button type="button"
                class="btn btn-primary"
                id="btnBuscar">
            Buscar
        </button>
    </div>

</form>
<?php
}

function ejercicio3(){
?>
<div class="col-md-6">

    <h3 class="text-center mb-4">
        Registro de Persona
    </h3>

    <form id="frmPersona">

        <div class="mb-3">
            <label for="txtNombre" class="form-label">
                Nombre
            </label>

            <input type="text"
                   class="form-control"
                   id="txtNombre"
                   placeholder="Ingrese su nombre"
                   required>
        </div>

        <div class="mb-3">
            <label for="txtEdad" class="form-label">
                Edad
            </label>

            <input type="number"
                   class="form-control"
                   id="txtEdad"
                   min="1"
                   max="120"
                   placeholder="Ingrese su edad"
                   required>
        </div>

        <div class="d-grid">
            <button type="button"
                    class="btn btn-primary"
                    id="btnGuardar">
                Guardar
            </button>
        </div>

    </form>

</div>
<?php
}

function ejercicio8(){
?>
<div class="col-md-6">

    <h3 class="text-center mb-4">
        Registro de Usuario
    </h3>

    <form id="frmUsuario">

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

        <div class="mb-3">
            <label for="txtEmail" class="form-label">
                Correo Electrónico
            </label>

            <input type="email"
                   class="form-control"
                   id="txtEmail"
                   name="txtEmail"
                   placeholder="ejemplo@correo.com"
                   required>
        </div>

        <div class="d-grid">
            <button type="button"
                    class="btn btn-primary"
                    id="btnGuardar">
                Guardar
            </button>
        </div>

    </form>

</div>
<?php
}

function ejercicio12(){
?>
<div class="col-md-6 mb-4">

    <h3 class="text-center mb-4">
        Registro de Producto
    </h3>

    <form id="frmProducto">

        <div class="mb-3">
            <label for="txtNombre" class="form-label">
                Nombre del Producto
            </label>

            <input type="text"
                   class="form-control"
                   id="txtNombre"
                   name="txtNombre"
                   placeholder="Ingrese el nombre del producto"
                   required>
        </div>

        <div class="mb-3">
            <label for="txtPrecio" class="form-label">
                Precio
            </label>

            <div class="input-group">
                <span class="input-group-text">$</span>

                <input type="number"
                       class="form-control"
                       id="txtPrecio"
                       name="txtPrecio"
                       step="0.01"
                       min="0"
                       placeholder="0.00"
                       required>
            </div>
        </div>

        <div class="mb-3">
            <label for="txtExistencia" class="form-label">
                Existencia
            </label>

            <input type="number"
                   class="form-control"
                   id="txtExistencia"
                   name="txtExistencia"
                   min="0"
                   placeholder="Cantidad disponible"
                   required>
        </div>

        <div class="d-grid">
            <button type="button"
                    class="btn btn-primary"
                    id="btnGuardar">
                Guardar Producto
            </button>
        </div>

    </form>

</div>
<?php
}
?>


















?>