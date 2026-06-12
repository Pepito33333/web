function menu(div,frm){
 
    contenedor=SeleccionarDiv(div);
    parametros={
        "frm":frm
    }
   
       $.ajax({
        type: "POST",
        url: "vistas.php",
        data: parametros,
       success: function (response) {
            contenedor.innerHTML=response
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