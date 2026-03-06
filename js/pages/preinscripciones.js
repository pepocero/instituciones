
let id = null;

//ESTO PREVIENE LA SELECCION DEL TEXTO AL HACER DOBLE CLIC
document.addEventListener('mousedown', function (event) {
       if (event.detail > 1) {
         event.preventDefault();
         // of course, you still do not know what you prevent here...
         // You could also check event.ctrlKey/event.shiftKey/event.altKey
         // to not prevent something useful.
       }
     }, false);
     



//FUNCION PARA ACTUALIZAR LOS DATOS DE LA TABLA
var update = function(cell, onRendered, success, cancel){        
       //create and style input
       let cellValue = cell.getValue(),    
       input = document.createElement("input");
   
      // input.setAttribute("type", "number");
   
       input.style.padding = "4px";
       input.style.width = "100%";
       input.style.boxSizing = "border-box";
   
       //input.value = cellValue; Si activo esto al hacer clic en una celda se muestra el valor que tiene la celda. Si se lo saco se muestra vacio
   
       onRendered(function(){
           input.focus();
           input.style.height = "100%";
           
       });
   
   col = cell.getColumn().getField();  

   function onChange(){
       if(input.value != cellValue){
           value = input.value;
           success(value);            
           
       }else{
           cancel();
       }
   }      
   
       //submit new value on blur or change
      // input.addEventListener("blur", onChange);
      input.addEventListener("blur", cancel); //Si hace clic afuera, se cancela la edicion
   
       //submit new value on enter when hit ENTER
       input.addEventListener("keydown", function(e){
           //alert(e.key);
             if(e.key == 'Enter'){

               if(col == "observaciones"){
                 onChange();
                 $.ajax({
                         url:'../xmlhttp/preinscripciones.php',
                         method:'POST',
                         data:{id:id, observaciones:value},
                         success:function(data)
                         {
                           alert("Datos actualizados");
                         }
                     });

           }
         }
           if(e.key == 'Escape'){
                cancel();
            }
       });
   
       return input;
   };

   var editCheck = function(cell){
   //cell - the cell component for the editable cell

   //get row data
   var data = cell.getRow().getData();

   return data.inscripto == 0; // Solo permite la edicion de las celdas que no estan validadas
   }

    //Generate action button
var printIcon = function(cell, formatterParams){
  var celda = cell.getRow().getData().inscripto;
  if(celda == 0){
    return "<div class='wrap-btn-preins'><span class='btn-preins-validar'>Validar Inscripción</span></div>";
  }else{
    return "<div class='wrap-btn-preins'><span class='btn-preins-validada'>Ya validada</span></div>";
  }
};

//Define Table
 
 var table = new Tabulator("#tabla_preinscripciones", {
    ajaxURL: "../ajax/preinscripciones.php",
    layout:"fitDataFill",
    minHeight:"300px",
   pagination:"local",
   paginationSize:6,
   paginationSizeSelector:[6, 8, 10],
   columns:[
   {title:"Fecha", field:"fecha", formatter:"datetime", width:100, formatterParams:{
    inputFormat:"yyyy-MM-dd",
    outputFormat:"dd/MM/yyyy",
    invalidPlaceholder:"(invalid date)",
}},
   {title:"Alumno", field:"alumno", headerFilter:true, headerFilterPlaceholder:"Buscar por Alumno...", formatter:"html", width:300},
   {title:"Materia", field:"materia", formatter:"html", width:200},
   {title:"Carrrera", field:"carrera", formatter:"html", width:300},
   {title:"Observaciones", field:"observaciones", editor:update, cellClick:function(e, cell){
                                                                 id = cell.getRow().getData().id;
                                                                 //alert(id);
                                                               }, editable:editCheck},
                                                               
   {title:"Acciones", formatter:printIcon, hozAlign:"center", width:200, cssClass:"col-acciones-preins", cellClick:function(e, cell){
                                                               inscripto = cell.getRow().getData().inscripto;
                                                               if(inscripto == 1){
                                                                   if (typeof Swal !== 'undefined') {
                                                                       Swal.fire({ icon: 'info', title: 'Información', text: 'La inscripción ya fue validada.' });
                                                                   } else { alert("La inscripción ya fue validada"); }
                                                                   return;
                                                               }
                                                               if (typeof Swal !== 'undefined') {
                                                                   Swal.fire({
                                                                       title: '¿Validar inscripción?',
                                                                       text: '¿Desea validar esta inscripción?',
                                                                       icon: 'question',
                                                                       showCancelButton: true,
                                                                       confirmButtonText: 'Sí, validar',
                                                                       cancelButtonText: 'Cancelar'
                                                                   }).then(function(result){
                                                                       if (result.isConfirmed) {
                                                                           var fecha = cell.getRow().getData().fecha;
                                                                           var idal = cell.getRow().getData().idal;
                                                                           var idmateria = cell.getRow().getData().idmateria;
                                                                           var idcarrera = cell.getRow().getData().idcarrera;
                                                                           var id_preinscripcion = cell.getRow().getData().id;
                                                                           $.ajax({
                                                                               url:'../xmlhttp/preinscripciones.php',
                                                                               method:'POST',
                                                                               data:{fecha:fecha, idal:idal, idmateria:idmateria, idcarrera:idcarrera, idpre:id_preinscripcion},
                                                                               success:function(){
                                                                                   Swal.fire({ icon: 'success', title: 'Éxito', text: 'Inscripción validada correctamente.' });
                                                                                   table.replaceData();
                                                                               }
                                                                           });
                                                                       }
                                                                   });
                                                               } else {
                                                                   if (confirm("¿Desea validar la inscripcion?")) {
                                                                       var fecha = cell.getRow().getData().fecha;
                                                                       var idal = cell.getRow().getData().idal;
                                                                       var idmateria = cell.getRow().getData().idmateria;
                                                                       var idcarrera = cell.getRow().getData().idcarrera;
                                                                       var id_preinscripcion = cell.getRow().getData().id;
                                                                       $.ajax({
                                                                           url:'../xmlhttp/preinscripciones.php',
                                                                           method:'POST',
                                                                           data:{fecha:fecha, idal:idal, idmateria:idmateria, idcarrera:idcarrera, idpre:id_preinscripcion},
                                                                           success:function(){ alert("Inscripción validada"); table.replaceData(); }
                                                                       });
                                                                   }
                                                               }
                                                               }},
   ],

  /* rowFormatter:function(row){
       //row - row component
       
       var data = row.getData();
       if(data.inscripto == 1){
           row.getElement().style.backgroundColor = "#FA7C7C";
           row.getElement().style.color = "#FFFFFF";
       }
       
   },
   */

});

let idalumno = null;

//CLIC SOBRE LA FILA
table.on("rowClick", function(e, row){     
   idalumno = row.getData().idal;
   //alert(idalumno);
     });


//DOBLE CLIC SOBRE LA FILA
table.on("rowDblClick", function(e, row){
   //e - the click event object
   //row - row component
   $("#id").val(idalumno);
   $("#formStudent").submit();
});

//BOTON FILTRO VER INSCRIPCIONES NO VALIDADAS
document.getElementById("filter-novalidado").addEventListener("click", function(){
   table.setFilter("inscripto", "=", "0");
});

//BOTON FILTRO VER INSCRIPCIONES VALIDADAS
document.getElementById("filter-validado").addEventListener("click", function(){
   table.setFilter("inscripto", "=", "1");
});

//BOTON FILTRO LIMPIAR FILTROS
document.getElementById("filter-clear").addEventListener("click", function(){
   table.clearFilter();
});