//TABLA LEGAJO ALUMNO
if(typeof datalegajo !== 'undefined'){

    let id="";
    let col="";
    let value="";

     //FUNCION XMLHTTP
     function xmlhttp () {
                var xmlhttp = new XMLHttpRequest();
                    xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {                            
                        //alert(value)
                        //window.location.reload()
                    }
                };
                xmlhttp.open("GET","../crud/update_cuatrimestre.php?id="+id+"&col="+col+"&value="+value,true);
                xmlhttp.send();
            }
    
 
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

                if(col == "acrelibro" || col == "acrefolio"){
                  onChange();
                  xmlhttp();
                  //alert ("Se actualizo el valor de "+col+" a "+value);
                  
              }else{
                if(input.value >10){
                    alert("El valor debe ser menor a 10");
                    cancel();
                }else{
                    onChange();
                    xmlhttp();
                }
              }
            }

            if(e.key == 'Escape'){
                 cancel();
             }
        });
    
        return input;
    };



    //FUNCION PARA EL EDITOR DE FECHA
    var dateEditor = function(cell, onRendered, success, cancel){        
        //create and style input
        var cellValue = cell.getValue(),    
        input = document.createElement("input");

        input.setAttribute("type", "date");

        input.style.padding = "4px";
        input.style.width = "100%";
        input.style.boxSizing = "border-box";

        input.value = cellValue;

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
        
        //El codigo comentado es para que se actualice al hacer clic afuera de la celda. Como no quiero que haga eso, el codigo hace que se cancele la edicion al hacer clic fuera de la celda:

    // input.addEventListener("blur", onChange);
    input.addEventListener("blur", cancel);

        //submit new value on enter
        input.addEventListener("keydown", function(e){
            if(e.key == 'Enter'){
                onChange();
                xmlhttp();
                //} else {
            //      window.location.reload()
                //}
            }

            if(e.key == 'Escape'){
                cancel();
            }
        });

        return input;
};


     //FUNCION PARA LA COLUMNA DE LA DIVISION (que en vez de poner "u", ponga "---")
     var division = function(cell, formatterParams){
        var data = cell.getValue();        
        cell.getElement().style.color ='#000000';
        cell.getElement().style.backgroundColor ='#EDEEFA';
        var relleno = "---";
        if (data == "u") {
            return relleno;
        }else{
            return data;
        }
    }





   
      

    //FUNCION COLOR FUENTE CELDAS
    var fonCell = function(cell, formatterParams){
        var data = cell.getValue();        
        //cell.getElement().style.color ='#000000';
        //cell.getElement().style.backgroundColor ='#EDEEFA';
        var cero = "";
        if (data == 0) {
            return cero;
        }else{
            return data;
        }
    }

    //FUNCION PARA LAS FECHAS NULAS
    var nullDate = function(cell, formatterParams){
        //cell.getElement().style.color ='#000000';
        //cell.getElement().style.backgroundColor ='#EDEEFA';
        var celda = cell.getValue();        
        var fecha = " ";
        if (celda === null || celda === "0000-00-00") {
            return fecha;
            //alert(fecha);
        }else{
          var data = luxon.DateTime.fromFormat(celda, "yyyy-MM-dd").toFormat("dd/MM/yyyy");                      
          return data;
          //alert(data);
          
       }  
    }


    
    

//TABLA PRINCIPAL DE FICHA DE ALUMNOS


    var legajo = new Tabulator("#tabuLegajo", {
        //reactiveData:true, //enable reactive data
        data:datalegajo,    
        layout:"fitDataStretch",
        pagination:"local",
        paginationSize:12,//Si aca le pongo true entonces deja predeterminado que muestre todos los registros. Esto funciona siempre que tenga puesto el height con alguna medida
        paginationSizeSelector:[12, 24, 36, true],
        selectable:true, //make rows selectable
        selectableRangeMode:"click",
         columns:[
             {//create column group
                 //title:"Carrera:", field:"carrera", headerHozAlign:"center",
            columns:[
                //{title: "Condicion", field: "cuatcondi", headerHozAlign: "center"},
                { title: "Condicion", field: "cuatcondi", headerHozAlign: "center", editor: "select", editorParams: function (cell) { 
                    return { values: ["regular", "libre", "promocion directa", "equivalencia", "final acreditado", "promocion directa foba"] }; 
                    }, 
                },
                
                {title: "Carrera", field: "cuatcar", headerHozAlign: "center", formatter:"html"},            
                
                {title: "Asignatura", field: "cuatmat", headerHozAlign: "center", formatter:"html"},
    
                {title:"Año", field:"anio", headerHozAlign:"center"},

                {title:"Division", field:"division", headerHozAlign:"center", editor: "select", editorParams: function (cell) { 
                    return { values: ["u", "a", "b"] }; 
                    }, //formatter:division
                },
                
            {title:"Docente", field:"fullnameprofe", headerHozAlign:"center", editor: "select", formatter:"html", editorParams: {values: getProfes}, formatterParams: getProfes},

                {title:"Fecha Inscripcion", field:"cuatfecha", editor:dateEditor, formatter:nullDate},
                
                
            
            {//create column group --  cssClass:"bg-secondary",
                title:"Calificación Cursada ", headerHozAlign:"center", 
            columns:[
                {title:"Fecha Cuat1", field:"fechacuat1", editor:dateEditor, formatter:nullDate},
                {title:"1 cuat", field:"cuat1", formatter:fonCell, editor:update},


                {title:"Fecha Cuat2", field:"fechacuat2", editor:dateEditor, formatter:nullDate},
                {title:"2 cuat", field:"cuat2", editor:update, formatter:fonCell},
                {title:"Fecha Recup", field:"fecharecup", editor:dateEditor, formatter:nullDate},
                {title:"Recup", field:"cuatrecup", editor:update, formatter:fonCell},
                
            ],},

            {//create column group
                title:"Acreditación ", headerHozAlign:"center", 
            columns:[
                {title:"Fecha", field:"acrefecha", editor:dateEditor, formatter:nullDate},
                {title:"Nota", field:"acrefinal", editor:update, formatter:fonCell},                
                {title:"Libro", field:"acrelibro", editor:update, formatter:fonCell},
                {title:"Folio", field:"acrefolio", editor:update, formatter:fonCell},
            ],},

    
            {//create column group  ---    cssClass:"bg-light",
                title:"Equivalencia ", headerHozAlign:"center",
            columns:[
                {title:"Fecha", field:"fecha_aprobacion", width:100, editor:dateEditor, formatter:nullDate},
                {title:"Nota", field:"nota", editor:update, formatter:fonCell},
                {title:"Institución", field:"institucion", width:"150", editor:update, formatter:fonCell},
            ],},
    
            
            
            
                    
            ],
        },
    
         ],  //Fin de columnas
    
    });

    function getProfes(){
        const formattedCondicion = [];
      if (profesores){
          for (let i = 0; i < profesores.length; i++){
              const profe = profesores[i];
              formattedCondicion[profe.id] = profe.id + " " + profe.apellido + " " + profe.nombre;
          }
      }
      return formattedCondicion;
    }
    
    
    
    //CLIC EN UNA CELDA
    legajo.on("cellClick", function(e, cell){
        //e - the click event object
        //cell - cell component
       col = cell.getColumn().getField();
       

     if (col == "cuatfecha" || col == "cuat1" || col == "cuat2" || col == "cuatrecup" || col == "fechacuat1" || col== "fechacuat2" || col=="fecharecup") {
        id = cell.getData().cuatid;
        //alert (id + "\n " + col);            
    }
    
    if (col == "fecha_aprobacion" || col == "nota" || col == "institucion") {
        id = cell.getData().eqid; 
        //alert (id + "\n " + col);              
    }
    
    if (col == "acrefinal" || col == "acrefecha" || col == "acrelibro" || col == "acrefolio") {
        id = cell.getData().acreid; 
        //alert (id + "\n " + col);                
    }
});







    //AL SELECCIONAR UN ELEMENTO DEL SELECT SE OBTINE LO SELECCIONADO Y LO ENVIA AL CRUD. (Se usa la funcion de celda editada)
    legajo.on("cellEdited", function(cell){
        //cell - cell component
        var col = cell.getColumn().getField();
        var condi = cell.getValue();
        var id = cell.getData().cuatid;

        cell.getElement().style.color ='#ffffff';
        cell.getElement().style.backgroundColor ='#EE1010';

        if (col == "cuatcondi") {

            var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {                            
                        //alert("Valor editado correctamente!")
                        //window.location.reload()
                    }
                };
            xmlhttp.open("GET","../crud/update_cuatrimestre.php?id="+id+"&col="+col+"&value="+condi,true);
            xmlhttp.send();
            
        }

        if (col == "fullnameprofe") {

            var prof = condi.split(" ");
            prof = prof[0];
            //alert(id);
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {                            
                        //alert("Valor editado correctamente!")
                        //window.location.reload()
                    }
                };
                xmlhttp.open("GET","../crud/update_cuatrimestre.php?id="+id+"&col="+col+"&value="+prof,true);
                xmlhttp.send();
            
        }


        if (col == "division") {

            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {                            
                    //alert("Valor editado correctamente!")
                    //window.location.reload()
                }
            };
            xmlhttp.open("GET","../crud/update_cuatrimestre.php?id="+id+"&col="+col+"&value="+condi,true);
            xmlhttp.send();
            
        }
    
        
});



    //ESTO PREVIENE LA SELECCION DEL TEXTO AL HACER DOBLE CLIC
    document.addEventListener('mousedown', function (event) {
        if (event.detail > 1) {
          event.preventDefault();
          // of course, you still do not know what you prevent here...
          // You could also check event.ctrlKey/event.shiftKey/event.altKey
          // to not prevent something useful.
        }
      }, false);

}





//BUSCAR ALUMNO SCRIPTS
if(typeof tabledata !== 'undefined'){

    document.getElementById("select-stats").innerHTML = 'Seleccione un alumno de la tabla';

    
    
//TABLA TABULATOR BUSCAR ALUMNO-------------------------------------------------------
var table = new Tabulator("#example-table", {
    data:tabledata,
    selectable:true, //make rows selectable
    selectable:1,
    selectableRollingSelection:true, // disable rolling selection    
    maxHeight:"50%",
    layout:"fitDataFill",
    pagination:"local",
    paginationSize:4,
    paginationSizeSelector:[15, 20, 30, 50, true],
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

}


if(typeof jsonfinales !== 'undefined'){
//TABULATOR TABLA MATERIAS PARA EXAMEN FINAL  ---------------------------------------------------------------------------------------


var cuat1 = '';
var cuat2 = '';
var cond = '';
var prom = '';
var apruebaCon = 4;
var colorYes = "#C5C8F5";
var colorNo = "#F5C7B1";
var colorPromo = "#FFFF00";
var nota = '';
var recup = '';

var table = new Tabulator("#tabulatorFinales", {
    data:jsonfinales,
    height:"400",
    layout:"fitDataStretch",
    pagination:"local",
    paginationSize:10,
    paginationSizeSelector:[10, 25, 50, 100, true],
    columns:[
       // {title:"id", field:"condicion", width:20},
        {title:"Condicion", field:"condi", width:180},
        {title:"Promueve con", field:"nota", width:150},
        {title:"Materia", field:"materia", formatter:"html"},
        {title:"Cuat 1", field:"cuat1", width:90},
        {title:"Cuat 2", field:"cuat2", width:90},        
        // {title:"Promedio", width:100, 
        //  formatter:
        //     function(row){                
        //         cuat1 = new Number(row.getData().cuat1);
        //         cuat2 = new Number(row.getData().cuat2);
        //         prom = (cuat1 + cuat2) / 2;
        //         return prom;
        //     },
        // },

        {title:"Recup", field:"recup", width:80}, 
        {title:"FINAL", width:130, formatter:
                          function(row){                
                           // cuat1 = new Number(row.getData().cuat1);
                           // cuat2 = new Number(row.getData().cuat2);
                           // prom = (cuat1 + cuat2) / 2;
                            cond = row.getData().condicion;
                            nota = row.getData().nota;
                            recup = row.getData().recup;
                            cuat1 = new Number(row.getData().cuat1);
                            cuat2 = new Number(row.getData().cuat2);

                              if (cuat1 >= nota && cuat2 >= nota && cond == 7) {  
                                  row.getElement().style.backgroundColor = colorPromo;
                                  return "<span>" + "Promociona" + "</span>";//Verificado

                                }else if (cuat1 >= nota && cuat2 >= nota && cond == 3) {
                                  row.getElement().style.backgroundColor = colorPromo;
                                  return "<span>" + "Promociona" + "</span>";//Verificado

                                }else if (cuat1 >= apruebaCon && cuat2 >= apruebaCon ){
                                  row.getElement().style.backgroundColor = colorYes;
                                  return "<span>" + "Puede rendir final" + "</span>";//Verificado

                                }else if (cuat1 < apruebaCon && cuat2 < apruebaCon && recup < apruebaCon){
                                    row.getElement().style.backgroundColor = colorNo;
                                    return "<span>" + "Desaprobado" + "</span>";//Verificado ------------------

                                }else if (cuat1 >= apruebaCon && cuat2 < apruebaCon && recup < apruebaCon){
                                    row.getElement().style.backgroundColor = colorNo;
                                    return "<span>" + "Desaprobado" + "</span>";//Verificado-------------------

                                }else if (cuat1 < apruebaCon && cuat2 >= apruebaCon && recup < apruebaCon){
                                    row.getElement().style.backgroundColor = colorNo;
                                    return "<span>" + "Desaprobado" + "</span>";//Verificado------------------

                                }else if (cuat1 < apruebaCon && cuat2 >= apruebaCon && recup >= apruebaCon){
                                    row.getElement().style.backgroundColor = colorYes;
                                    return "<span>" + "Puede rendir final" + "</span>";//verificado---------------
  
                                }else if (cuat1 >= apruebaCon && cuat2 < apruebaCon && recup >= apruebaCon){
                                    row.getElement().style.backgroundColor = colorYes;
                                    return "<span>" + "Puede rendir final" + "</span>";//Verificado

                                }

                                

                          }, 
        },     
    ],  



});
}







// PROVINCIA !!! -------------------------------------------------------------------------------------------------------------------
$("#provincia").change(function(){
        
    var seleccionado = $("#provincia").val();
    
    $("#ciudad").hide();
    //alert(seleccionado);
  

    var xmlhttp = new XMLHttpRequest();
  xmlhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {

      // const respuesta = this.responseText;

     //  document.getElementById("txtHint").innerText = respuesta;

      const sample = this.responseText; //ACA GUARDO LA RESPUESTA EN LA VARIABLE SAMPLE  
      var substr = sample.substring(sample.indexOf('<aca>'));//ESTO ELIMINA TODO EL TEXTO ANTERIOR AL TAG aca
      document.getElementById("txtHint").innerHTML = substr; //ESTO IMPRIME EL RESULTADO EN HTML
 


    }
  };
  xmlhttp.open("GET","../xmlhttp/xmlhttp_ciudades.php?q="+seleccionado,true);
  xmlhttp.send();

  });



  // PROVINCIA NACIMIENTO -------------------------------------------------------------------------------------------------------------------
$("#provincianac").change(function(){
        
    var seleccion = $("#provincianac").val();
    
    $("#ciudadnac").hide();
    //alert(seleccionado);
  

    var xmlhttp = new XMLHttpRequest();
  xmlhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {

      // const respuesta = this.responseText;

     //  document.getElementById("txtHint").innerText = respuesta;

      const sample = this.responseText; //ACA GUARDO LA RESPUESTA EN LA VARIABLE SAMPLE  
      var substr = sample.substring(sample.indexOf('<aca>'));//ESTO ELIMINA TODO EL TEXTO ANTERIOR AL TAG aca
      document.getElementById("ciudad_nac").innerHTML = substr; //ESTO IMPRIME EL RESULTADO EN HTML
 


    }
  };
  xmlhttp.open("GET","../xmlhttp/xmlhttp_ciudad_nac.php?q="+seleccion,true);
  xmlhttp.send();

  });







  var tabuMat = !!document.getElementById("tabuMat"); //Aca compruebo si existe el div tabuMat
if (tabuMat) {
  //TABLA INSCRIPCION A MATERIAS  ---------------------------------------------------------------------------------------------
var tablemat = new Tabulator("#tabuMat", {
    data:[],
    height:"300",
    pagination:"local",
    paginationSize:10,
    paginationSizeSelector:[10, 25, 50, 100],
    selectable:true,
    layout:"fitColumns",
    //autoColumns:true,
    columns:[
        {formatter:"rowSelection", titleFormatter:"rowSelection", hozAlign:"center", headerSort:false, width:50, cellClick:function(e, cell){
        cell.getRow().toggleSelect();
      }},
        //{title:"id", field:"id"},
        {title:"Materia", field:"materia", formatter:"html"},
    ],

});

}


var btnDelete = !!document.getElementById("btnDelete"); //Aca compruebo si existe el boton de borrar alumno
if (btnDelete) {
    document.getElementById("btnDelete").addEventListener("click", function(){
        if (confirm("CUIDADO: \n Esto es irreversible! \n ¿¿Desea borrar al alumno??")) {
          //si le das al boton de aceptar ocurre esto: Borra al alumno
          var xmlhttp = new XMLHttpRequest();
          xmlhttp.onreadystatechange = function() {
          if (this.readyState == 4 && this.status == 200) {         
            alert('Alumno Eliminado!');    
            window.location.replace('http://www.pepocero.com/danzadhec/php/buscar_alumno.php')
          }
        };
        xmlhttp.open("GET","../xmlhttp/xmlhttp_borrar_alumno.php?id="+idAlumno,true);
        xmlhttp.send();    
        } else {
          alert('Eliminación Cancelada');
        }    
    });
}