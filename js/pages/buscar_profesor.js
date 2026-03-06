
// OCULTAR BOTONES AL CARGAR LA PAGINA
$( document ).ready(function() {
    $('#boton').hide();    
});
  

  
  let aux = '';
  document.getElementById("select-stats").innerHTML = 'Seleccione un profesor de la tabla';



//TABLA TABULATOR-------------------------------------------------------
var table = new Tabulator("#example-table", {
    ajaxURL: "../ajax/ver_profesores.php", //ajax URL
    selectable:true, //make rows selectable
    selectable:1,
    selectableRollingSelection:true, // disable rolling selection 
    height:"100%",   
    maxHeight:"50%",
    pagination:"local",
    paginationSize:4,
    paginationSizeSelector:[4, 20, 30, 50],
    layout:"fitDataFill",
    placeholder:"No hay datos para mostrar", 
    columns:[        
         {title:"", field:"dni", headerFilter:true, headerFilterPlaceholder:"DNI...", width:360},
		{title:"", field:"apellido", headerFilter:true, headerFilterPlaceholder:"Apellido...", width:360},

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
        var imgSrc = (data.imagen && data.imagen.trim() !== '') ? data.imagen : '../images/user.png';
        cellContents = "<td><img src='" + imgSrc + "' width='60' height='60' class='rounded-circle' style='margin-right:2rem;' onerror=\"this.src='../images/user.png'\"></td>";

        //add row data on right hand side
        cellContents += "<td><div><strong>Apellido y Nombre:</strong> " + data.apellido + ', ' + data.nombre + "</div><div><strong>DNI:</strong> " + data.dni + "</div><div><strong>Telefono:</strong> " + data.telefono + "</div><div><strong>Fecha Nacimiento:</strong> " +moment(data.fecha_nac).format('DD/MM/YYYY') + "</div></td>"

        rowTabletr.innerHTML = cellContents;

        rowTable.appendChild(rowTabletr);

        //append newly formatted contents to the row
        element.append(rowTable);
    },




});

table.on("rowClick", function(e, row){
    //e - the click event object
    //row - row component
    aux = row.getData().id;
        document.getElementById("select-stats").innerHTML = row.getData().apellido + ', ' + row.getData().nombre;
        $('#boton').show(); 
});


//DOBLE CLIC SOBRE LA FILA
table.on("rowDblClick", function(e, row){
    //e - the click event object
    //row - row component
    aux = row.getData().id;
    $("#id").val(aux);
    $("#formProfesor").submit();
});


// FUNCION BOTON -----------------------------------------------------------------
$(document).ready(function(){
  $("#boton").click(function(){
    
    $("#id").val(aux);
    $("#formProfesor").submit();
  });
});
