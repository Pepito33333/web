function menu(div, frm){
    contenedor = SeleccionarDiv(div);
    parametros = {
        "frm": frm
    }

    $.ajax({
        type: "POST",
        url: "vistas.php",
        data: parametros,
        success: function(response){
            console.log(response)
            contenedor.innerHTML = response
        }
    });
}

function SeleccionarDiv(div){

    switch(div){
        case 1:
            contenedor = document.getElementById('contenido');
        break;

        case 2:
            contenedor = document.getElementById('Contenedor1');
        break;

        case 3:
            contenedor = document.getElementById('Contenedor2');
        break;

        case 4:
            contenedor = document.getElementById('Contenedor3');
        break;
    }

    return contenedor;
}

function Ejercicio1R(div, opcionBoton){
    contenedor = SeleccionarDiv(div);
    parametros = {"opcionBoton": opcionBoton}

    $.ajax({
        type: "POST",
        url: "Ejercicio1.php",
        data: parametros,
        success: function(response){
            console.log(response)
            contenedor.innerHTML = response
        }
    });
}

function Ejercicio2(){
    texto = document.getElementById("txtBusqueda").value;
    alert(texto);
}

function Ejercicio3R(div){
    contenedor = SeleccionarDiv(div);

    nombre = document.getElementById("txtNombre").value;
    edad = document.getElementById("txtEdad").value;

    parametros = {
        txtNombre: nombre,
        txtEdad: edad
    }

    $.ajax({
        type: "POST",
        url: "procesar.php",
        data: parametros,
        success: function(response){
            console.log(response)
            contenedor.innerHTML = response
        }
    });
}

function Ejercicio6R(div){

    contenedor = SeleccionarDiv(div);

    parametros = { "frm": "Ejercicio6R"}

    $.ajax({
        type: "POST",
        url: "vistas.php",
        data: parametros,
        success: function(response){
            console.log(response)
            contenedor.innerHTML = response
        }
    });
}

function Ejercicio8R(div){

    contenedor = SeleccionarDiv(div);

    nombre = document.getElementById('txtNombre').value;
    email = document.getElementById('txtEmail').value;

    parametros = { "frm": "Ejercicio8R","nombre": nombre,"email": email}

    $.ajax({
        type: "POST",
        url: "vistas.php",
        data: parametros,
        success: function(response){
            console.log(response)
            contenedor.innerHTML = response
        }
    });
}

function Ejercicio9R(div){

    contenedor = SeleccionarDiv(div);

    id = document.getElementById('txtId').value;
    nuevo_email = document.getElementById('txtNuevoEmail').value;

    parametros = {
        "frm": "Ejercicio9R",
        "id": id,
        "nuevo_email": nuevo_email
    }

    $.ajax({
        type: "POST",
        url: "vistas.php",
        data: parametros,
        success: function(response){
            console.log(response)
            contenedor.innerHTML = response
        }
    });
}

function Ejercicio10R(div){

    contenedor = SeleccionarDiv(div);

    id = document.getElementById('txtId').value;

    parametros = {
        "frm": "Ejercicio10R",
        "id": id
    }

    $.ajax({
        type: "POST",
        url: "vistas.php",
        data: parametros,
        success: function(response){
            console.log(response)
            contenedor.innerHTML = response
        }
    });
}

function Ejercicio11R(div){

    contenedor = SeleccionarDiv(div);

    nombre = document.getElementById('txtNombre').value;
    email = document.getElementById('txtEmail').value;

    parametros = {
        "frm": "Ejercicio11R",
        "nombre": nombre,
        "email": email
    }

    $.ajax({
        type: "POST",
        url: "vistas.php",
        data: parametros,
        success: function(response){
            console.log(response)
            contenedor.innerHTML = response
        }
    });
}

function Ejercicio12R(div){

    contenedor = SeleccionarDiv(div);

    nombre = document.getElementById('txtNombre').value;
    precio = document.getElementById('txtPrecio').value;
    existencia = document.getElementById('txtExistencia').value;

    parametros = {
        "frm": "Ejercicio12R",
        "nombre": nombre,
        "precio": precio,
        "existencia": existencia
    }

    $.ajax({
        type: "POST",
        url: "vistas.php",
        data: parametros,
        success: function(response){
            console.log(response)
            contenedor.innerHTML = response
        }
    });
}

function Ejercicio13R(div){

    contenedor = SeleccionarDiv(div);

    parametros = {
        "frm": "Ejercicio13R"
    }

    $.ajax({
        type: "POST",
        url: "vistas.php",
        data: parametros,
        success: function(response){
            console.log(response)
            contenedor.innerHTML = response
        }
    });
}

function Ejercicio14R(div){

    contenedor = SeleccionarDiv(div);

    nombre = document.getElementById('txtNombre').value;

    parametros = {
        "frm": "Ejercicio14R",
        "nombre": nombre
    }

    $.ajax({
        type: "POST",
        url: "vistas.php",
        data: parametros,
        success: function(response){
            console.log(response)
            contenedor.innerHTML = response
        }
    });
}

function Ejercicio15R(div){

    contenedor = SeleccionarDiv(div);

    parametros = {
        "frm": "Ejercicio15R"
    }

    $.ajax({
        type: "POST",
        url: "vistas.php",
        data: parametros,
        success: function(response){
            console.log(response)
            contenedor.innerHTML = response
        }
    });
}

function Ejercicio16R(div){

    contenedor = SeleccionarDiv(div);

    id = document.getElementById('txtId').value;
    nuevo_email = document.getElementById('txtNuevoEmail').value;

    parametros = {
        "frm": "Ejercicio16R",
        "id": id,
        "nuevo_email": nuevo_email
    }

    $.ajax({
        type: "POST",
        url: "vistas.php",
        data: parametros,
        success: function(response){
            console.log(response)
            contenedor.innerHTML = response
        }
    });
}

function Ejercicio21R(div){

    contenedor = SeleccionarDiv(div);

    parametros = {
        "frm": "Ejercicio21R"
    }

    $.ajax({
        type: "POST",
        url: "vistas.php",
        data: parametros,
        success: function(response){
            console.log(response)
            contenedor.innerHTML = response
        }
    });
}