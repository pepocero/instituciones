// OCULTAR BOTONES AL CARGAR LA PAGINA
$( document ).ready(function() {
    $('#boton').hide();    
});

let aux = '';
document.getElementById("select-stats").innerHTML = 'Seleccione un alumno de la tabla';

 //ESTO PREVIENE LA SELECCION DEL TEXTO AL HACER DOBLE CLIC
 document.addEventListener('mousedown', function (event) {
    if (event.detail > 1) {
      event.preventDefault();
      // of course, you still do not know what you prevent here...
      // You could also check event.ctrlKey/event.shiftKey/event.altKey
      // to not prevent something useful.
    }
  }, false);







//BUSCAR ALUMNO SCRIPTS
document.getElementById("select-stats").innerHTML = 'Seleccione un alumno de la tabla';



//TABLA TABULATOR BUSCAR ALUMNO-------------------------------------------------------
var table = new Tabulator("#example-table", {
ajaxURL:"../ajax/ver_alumnos.php", //ajax URL
selectable:true, //make rows selectable
selectable:1,
selectableRollingSelection:true, // disable rolling selection    
maxHeight:"50%",
layout:"fitDataFill",
pagination:"local",
paginationSize:4,
paginationSizeSelector:[15, 20, 30, 50],
placeholder:"No hay datos para mostrar", 
columns:[    
       {title:"", field:"dni", headerFilter:true, headerFilterPlaceholder:"Buscar por DNI...", width:150},
       {title:"", field:"apellido", headerFilter:true, headerFilterPlaceholder:"Buscar por Apellido...", width:150},      
],

rowFormatter:function(row){
    var element = row.getElement(),
    data = row.getData(),
    width = element.offsetWidth,
    rowTable, cellContents;

    //clear current row data
    while(element.firstChild) element.removeChild(element.firstChild);

    //define a table layout structure and set width of row
    rowTable = document.createElement("table")
    // rowTable.style.width = (width - 1) + "px";

    rowTabletr = document.createElement("tr");

    //add image on left of row
    cellContents = "<td><img src='" + data.imagen + "' width='70' height='70' class='rounded-circle' style='margin-right:2rem;'></td>";

    //add row data on right hand side
    cellContents += "<td><div><strong>Apellido y Nombre:</strong> " + data.apellido + ', ' + data.nombre + "</div><div><strong>DNI:</strong> " + data.dni + "</div><div><strong>Telefono:</strong> " + data.telefono + "</div><div><strong>Fecha Nacimiento:</strong> " + moment(data.fecha_nac).format('DD/MM/YYYY') + "</div></td>"

    rowTabletr.innerHTML = cellContents;

    rowTable.appendChild(rowTabletr);

    //append newly formatted contents to the row
    element.append(rowTable);
},

});

//CLIC SOBRE LA FILA
table.on("rowClick", function(e, row){     
    aux = row.getData().id;
    document.getElementById("select-stats").innerHTML = row.getData().apellido + ', ' + row.getData().nombre;
    $('#boton').show(); 

  });


//DOBLE CLIC SOBRE LA FILA
table.on("rowDblClick", function(e, row){
//e - the click event object
//row - row component
$("#id").val(aux);
$("#formStudent").submit();
});

// FUNCION BOTON -----------------------------------------------------------------
$(document).ready(function(){
$("#boton").click(function(){

$("#id").val(aux);
$("#formStudent").submit();
});
});
