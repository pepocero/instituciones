let col="";
let value="";
let id = document.getElementById("id").value;

/*SELECTOR FILTRO TABLA CUAQURIMESTRES
document.addEventListener("DOMContentLoaded", function() {
    $.ajax({
        url:'../ajax/ficha_legajo.php',
        method:'POST',
        data:{control:"t_cuat", id:id},
        success:function(data){
            var miSelector = document.getElementById("miSelector");
            var opcionesSet = new Set(); // Utilizamos un conjunto para almacenar opciones únicas

            //formatear json
            var data = JSON.parse(data);
            data.forEach(function(item) {
                var option = document.createElement("option");
                option.value = item.carrera;
                option.text = item.carrera;
                // Agregar la opción al conjunto solo si no existe ya, de esta forma evito las carreras duplicadas
                if (!opcionesSet.has(option.value)) {
                    opcionesSet.add(option.value);
                    miSelector.appendChild(option);
                }
            });
        }
    });

});
*/


 //FUNCION PARA EL EDITOR DE FECHA
 var dateEditor = function(cell, onRendered, success, cancel){        
    //create and style input
    var cellValue = cell.getValue();    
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

    function onChange(){
        if(input.value != cellValue){
            success(input.value);  
            //alert(input.value)           
        }else{
            cancel();
        }
    }    
    
    input.addEventListener("blur", cancel);
    //input.addEventListener("blur", onChange);

        //submit new value on enter
        input.addEventListener("keydown", function(e){
            if(e.key == 'Enter'){
                onChange();
            }

            if(e.key == 'Escape'){
                cancel();
            }
        });

        //Le agregué esto para que cuando se cambia la fecha se guarden los datos. El listener detecta el cambio y pone el valor en la celda y detecta que se edito la celda y se ejecuta lo que hay en cell edited de la tabla.
        //input.addEventListener("change", function(e){            
               // onChange();            
      //  });//--------------------

        return input;
};

// Opciones de años para el selector de Ciclo (desde 2000 hasta año actual + 3)
function aniosCiclo() {
    var anios = [];
    var actual = new Date().getFullYear();
    for (var y = 2000; y <= actual + 3; y++) anios.push(y);
    return anios;
}

// Abrir modal de edición de ciclo (doble clic o menú contextual)
function abrirModalEditarCiclo(cellComp) {
    if (window.getSelection) window.getSelection().removeAllRanges();
    var valorActual = (cellComp.getValue() || '').toString().trim();
    var inputOptions = { '': '(vacío)' };
    aniosCiclo().forEach(function(y) { inputOptions[String(y)] = String(y); });
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Editar ciclo',
            input: 'select',
            inputOptions: inputOptions,
            inputValue: valorActual || '',
            showCancelButton: true,
            confirmButtonText: 'Guardar',
            cancelButtonText: 'Cancelar'
        }).then(function(result) {
            if (result.isConfirmed) {
                var nuevoValor = (result.value || '').trim();
                cellComp.setValue(nuevoValor);
                cellComp.getTable().redraw();
                var rowData = cellComp.getData();
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.open("GET", "../crud/update_cuatrimestre.php?id=" + rowData.id + "&col=ano_lectivo&value=" + encodeURIComponent(nuevoValor), true);
                xmlhttp.send();
                cellComp.getElement().style.color = '#ffffff';
                cellComp.getElement().style.backgroundColor = '#EE1010';
            }
        });
    } else {
        var sel = window.prompt('Año (2000-' + (new Date().getFullYear() + 3) + ', vacío para borrar):', valorActual);
        if (sel !== null) {
            var nv = sel.trim();
            if (aniosCiclo().indexOf(parseInt(nv, 10)) === -1 && nv !== '') return;
            cellComp.setValue(nv);
            cellComp.getTable().redraw();
            var rowData = cellComp.getData();
            var xmlhttp = new XMLHttpRequest();
            xmlhttp.open("GET", "../crud/update_cuatrimestre.php?id=" + rowData.id + "&col=ano_lectivo&value=" + encodeURIComponent(nv), true);
            xmlhttp.send();
            cellComp.getElement().style.color = '#ffffff';
            cellComp.getElement().style.backgroundColor = '#EE1010';
        }
    }
}

//TABLA CUATRIMESTRES
var table_cuat = new Tabulator("#tabla_cuatrimestres", {
    //ajaxURL: "../ajax/ficha_legajo.php?id="+id+"&control=tablaPrincipal",
    ajaxURL: "../ajax/ficha_legajo.php",
    ajaxConfig:"POST", //ajax HTTP request type
    ajaxParams: function() { return { id: id, control: "t_cuat", _t: Date.now() }; },
    height: 380,
    pagination:"local",
    paginationSize:12,
    paginationSizeSelector:[12, 20, 30],
    layout:"fitData",
    resizableColumns:true,
    selectableRows:true,
    selectableRowsRangeMode:"click",
    columns:[
        //{title:"id", field:"id"},
        {title:"Inscripcion", field:"fecha", editor:dateEditor, formatter:"datetime", headerFilter:"input", minWidth:100, formatterParams:{
            inputFormat:"yyyy-MM-dd",
            outputFormat:"dd/MM/yyyy",
            invalidPlaceholder:"(no establecida)",
            }},
        {title:"Ciclo", field:"ano_lectivo", headerFilter:"input", minWidth:70, formatter:function(cell){ var v=cell.getValue(); return "<span class=\"celda-ciclo-no-select\">"+(v?v:"")+"</span>"; },
            contextMenu:function(e, cell){
                e.preventDefault();
                return [
                    { label: "<span class='tabulator-menu-titulo'>Acciones</span>", disabled: true },
                    { separator: true },
                    { label: "<i class='fas fa-edit'></i> Editar ciclo", action: function(ev, cellComp) { abrirModalEditarCiclo(cellComp); } }
                ];
            }
        },
        {title:"Carrera", field:"carrera", formatter:"html", headerFilter:"input", minWidth:120},
        {title:"Materia", field:"materia", formatter:"html", headerFilter:"input", minWidth:150},
        {title:"Año", field:"anio", headerFilter:"input", minWidth:60},
        {title:"Division", field:"division", headerHozAlign:"center", editor: "list", minWidth:80, editorParams:{ 
            values:["u", "a", "b"],  
            }, 
        },
        {title:"Condición", field:"condicion", editor:"list", minWidth:110, editorParams:{
            values: condiciones //Esto se obtiene en una consulta MySQL
            },
            formatter:function(cell, formatterParams, onRendered) {
            if (cell.getValue() > 0) {
                return condiciones.find(obj => obj.value == cell.getValue()).label
                } else {
                return cell.getValue()
                }
    
            }
        },
        {title:"Profesor", field:"profesor", formatter:"html", minWidth:180,
            contextMenu:function(e, cell){
                e.preventDefault();
                var idProfesor = cell.getData().id_profesor;
                if (idProfesor) {
                    return [
                        {
                            label: "<span class='tabulator-menu-titulo'>Acciones</span>",
                            disabled: true
                        },
                        { separator: true },
                        {
                            label: "<i class='fas fa-user-graduate'></i> Ir al legajo del profesor",
                            action: function(ev, cellComp) {
                                window.location.href = "ficha_profesor.php?id=" + cellComp.getData().id_profesor;
                            }
                        },
                        {
                            label: "<i class='fas fa-book'></i> Asignar materias al profesor",
                            action: function(ev, cellComp) {
                                window.location.href = "asignar_profesor_materia.php?id=" + cellComp.getData().id_profesor;
                            }
                        }
                    ];
                }
                return [];
            }
        }, 
        {title:"Fecha Cuat1", field:"fechacuat1", minWidth:100, editor:dateEditor, formatter:"datetime", formatterParams:{
            inputFormat:"yyyy-MM-dd",
            outputFormat:"dd/MM/yyyy",
            invalidPlaceholder:"(no establecida)",
            }},
        {title:"Cuat1", field:"cuat1", editor:"input", minWidth:65},
        {title:"Fecha Cuat2", field:"fechacuat2", editor:dateEditor, minWidth:100, formatter:"datetime", formatterParams:{
            inputFormat:"yyyy-MM-dd",
            outputFormat:"dd/MM/yyyy",
            invalidPlaceholder:"(no establecida)",
            }},
        {title:"Cuat2", field:"cuat2", editor:"input", minWidth:65},
        {title:"Fecha Recup", field:"fecharecup", editor:dateEditor, formatter:"datetime", minWidth:95, formatterParams:{
            inputFormat:"yyyy-MM-dd",
            outputFormat:"dd/MM/yyyy",
            invalidPlaceholder:"(no establecida)",
            }},
        {title:"Recup", field:"recup", editor:"input", minWidth:60},
        

    ],
});

/* Evitar selección en celda Ciclo: mousedown en el contenedor */
document.getElementById("tabla_cuatrimestres").addEventListener("mousedown", function(e) {
    if (e.target && e.target.closest && e.target.closest(".celda-ciclo-no-select")) {
        e.preventDefault();
        e.stopPropagation();
    }
}, true);

table_cuat.on("cellDblClick", function(e, cell) {
    if (cell && cell.getColumn && cell.getColumn().getField() === "ano_lectivo") {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        if (window.getSelection) window.getSelection().removeAllRanges();
        abrirModalEditarCiclo(cell);
    }
});

//TABLA ACREDITACION
var table_acre = new Tabulator("#tabla_acreditacion", {
    //ajaxURL: "../ajax/legajo.php?id="+id+"&control=tablaPrincipal",
    ajaxURL: "../ajax/ficha_legajo.php",
    ajaxConfig:"POST", //ajax HTTP request type
    ajaxParams: {id:id, control:"t_acre"},
    height: 380,
    layout:"fitData",
    resizableColumns:true,
    pagination:"local",
    paginationSize:12,
    paginationSizeSelector:[12, 24, 36],
    selectable:true, //make rows selectable
    selectableRangeMode:"click",
    columns:[
        //{title:"id", field:"id"},
        {title:"Fecha", field:"fecha", minWidth:100, editor:dateEditor, formatter:"datetime", headerFilter:"input", formatterParams:{
            inputFormat:"yyyy-MM-dd",
            outputFormat:"dd/MM/yyyy",
            invalidPlaceholder:"(no establecida)",
            }},
        {title:"Ciclo", field:"ano_lectivo", headerFilter:"input", minWidth:70},
        {title:"Carrera", field:"carrera", formatter:"html", headerFilter:"input", minWidth:120},
        {title:"Materia", field:"materia", formatter:"html", headerFilter:"input", minWidth:150},
        {title:"Año", field:"anio", headerFilter:"input", minWidth:55},
        {title:"Profesor", field:"profesor", formatter:"html", minWidth:180,
            contextMenu:function(e, cell){
                e.preventDefault();
                var idProfesor = cell.getData().id_profesor;
                if (idProfesor) {
                    return [
                        { label: "<span class='tabulator-menu-titulo'>Acciones</span>", disabled: true },
                        { separator: true },
                        { label: "<i class='fas fa-user-graduate'></i> Ir al legajo del profesor", action: function(ev, cellComp) {
                            window.location.href = "ficha_profesor.php?id=" + cellComp.getData().id_profesor;
                        }},
                        { label: "<i class='fas fa-book'></i> Asignar materias al profesor", action: function(ev, cellComp) {
                            window.location.href = "asignar_profesor_materia.php?id=" + cellComp.getData().id_profesor;
                        }}
                    ];
                }
                return [];
            }
        },
        {title:"Nota", field:"final", editor:"input", minWidth:60},
        {title:"Libro", field:"libro", editor:"input", minWidth:70},
        {title:"Folio", field:"folio", editor:"input", minWidth:70},
        {title:"Institucion", field:"institucion", editor:"input", minWidth:100},
        {title:"Condicion", field:"condicion", minWidth:110},
        /*
        {title:"Condición", field:"condicion", editor:"list", editorParams:{
            values: condiciones //Este profes se obtiene en una consulta MySQL
            },
            formatter:function(cell, formatterParams, onRendered) {
            if (cell.getValue() > 0) {
                return condiciones.find(obj => obj.value == cell.getValue()).label
                } else {
                return cell.getValue()
                }
    
            }
        },
        */ 
    ],
});


//TABLA EQUIVALENCIAS
/*
var table_equi = new Tabulator("#tabla_equivalencias", {
    //ajaxURL: "../ajax/legajo.php?id="+id+"&control=tablaPrincipal",
    ajaxURL: "../ajax/ficha_legajo.php",
    ajaxConfig:"POST", //ajax HTTP request type
    ajaxParams: {id:id, control:"t_equi"},
    layout:"fitColumns",
    //pagination:"local",
    //paginationSize:12,
    //paginationSizeSelector:[12, 24, 36, true],
    selectable:true, //make rows selectable
    selectableRangeMode:"click",
    columns:[
        //{title:"id", field:"id"},
        {title:"Fecha", field:"fecha_aprobacion", width:"100", editor:dateEditor, formatter:"datetime", headerFilter:"input", formatterParams:{
            inputFormat:"yyyy-MM-dd",
            outputFormat:"dd/MM/yyyy",
            invalidPlaceholder:"(no establecida)",
            }},
        {title:"Carrera", field:"carrera", formatter:"html", headerFilter:"input"},
        {title:"Materia", field:"materia", formatter:"html", headerFilter:"input"},
        {title:"Año", field:"anio", headerFilter:"input"},
        {title:"Institucion", field:"institucion", formatter:"html", editor:"input"},
        {title:"Nota", field:"nota", editor:"input"}, 
        {title:"Libro", field:"libro", editor:"input"},
        {title:"Folio", field:"folio", editor:"input"},
        
    ],
});
*/
// CON ESTO EL SELECTOR CREADO FUNCIONA COMO UN FILTRO DE LA TABLA CUATRIMESTRES (Por ahora no lo voy a usar...)
/*
miSelector.addEventListener("change", function () {
    var selectedCarrera = miSelector.value;
    table_cuat.setFilter("carrera", "=", selectedCarrera);
});
// Agrega el evento al botón para limpiar el filtro
var limpiarFiltroBtn = document.getElementById("limpiarFiltro");
limpiarFiltroBtn.addEventListener("click", function() {
    miSelector.selectedIndex = 0; // Vuelve a seleccionar la opción predeterminada
    table_cuat.clearFilter(); // Limpia el filtro en la tabla
});
*/

//Aca va el codigo para cuando se editan las celdas de la tabla cuatrimestres. Tambien funciona con los selects
table_cuat.on("cellEdited", function(cell){
    //cell - cell component
    var col = cell.getColumn().getField(); //COLUMNA
    var cellValue = cell.getValue();//ESTE ES EL ID DE CONDICION AL SELECIONAR UNA OPCION DEL SELECT DE CONDICION
    var id = cell.getData().id; //ESTE ES EL ID DE LA FILA DE CUATRIMESTRES
    //alert(cellValue);

    cell.getElement().style.color ='#ffffff';
    cell.getElement().style.backgroundColor ='#EE1010';
    
    //funcion ajax para enviar los datos al crud
        function xmlhttp (){
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {                            
                        //alert("Valor editado correctamente!")
                        //window.location.reload();               
                    }
                };
                xmlhttp.open("GET","../crud/update_cuatrimestre.php?id="+id+"&col="+col+"&value="+cellValue,true);
                xmlhttp.send();
        }


    if (col == "profesor") {    

        if (cellValue != '') {
            //Creo una variable para guardar la etiqueta del profesor          
            var profesorLabel = profesores.find(obj => obj.value == cell.getValue()).label;

            //Aca directamente le cambia el valor al profesor asignado
           // xmlhttp();
           setTimeout(() => {
            Swal.fire({
                title: 'Atención',
                html: `Establecer el profesor a <strong>${profesorLabel}</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Asignar!'
            }).then((result) => {                
                if (result.isConfirmed) {
                    xmlhttp();
                    Swal.fire('Asignado!', 'Valor cambiado correctamente.', 'success');
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    cell.restoreOldValue();
                    cell.getElement().style.color = '#000000';
                    cell.getElement().style.backgroundColor = '#FFFFFF';
                    Swal.fire('Cancelado', 'No se han efectuado cambios.', 'error');
                }
            });
        }, 0);


        }else{
            cell.restoreOldValue();//restaura el valor anterior
            //Le quito el color rojo de la celda
            cell.getElement().style.color ='#000000';
            cell.getElement().style.backgroundColor ='#FFFFFF';
        }
        
        

    }else if(col == "condicion"){
        
        if (cellValue != '') {
            //Creo una variable para guardar la etiqueta de la condicion
            var condicionLabel = condiciones.find(obj => obj.value == cell.getValue()).label;

            setTimeout(() => {
                Swal.fire({
                    title: 'Atención',
                    html: `Establecer la condición a <strong>${condicionLabel}</strong>?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Asignar!'
                }).then((result) => {
                    //console.log("Resultado de SweetAlert:", result);
                    if (result.isConfirmed) {
                        xmlhttp();
                        Swal.fire('Asignado!', 'Valor cambiado correctamente.', 'success');
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        cell.restoreOldValue();
                        cell.getElement().style.color = '#000000';
                        cell.getElement().style.backgroundColor = '#FFFFFF';
                        Swal.fire('Cancelado', 'No se han efectuado cambios.', 'error');
                    }
                });
            }, 0);

        }else{
            cell.restoreOldValue();//restaura el valor anterior
            //Le quito el color rojo de la celda
            cell.getElement().style.color ='#000000';
            cell.getElement().style.backgroundColor ='#FFFFFF';
        }

//ACA LE AGREGUE col == "fecha" en el || del IF:
    }else if(col == "fecha" || col == "fechacuat1" || col == "fechacuat2" || col == "fecharecup"){
        if(cellValue == ''){
            cellValue = '0000-00-00';
            xmlhttp();
        }else{
            xmlhttp();
        }
        
//ESTA MODIFICACION LA PIDIO DIEGO PARA LAS FECHAS DE INSCRIPCION
    }else if (col == "cuat1" || col == "cuat2"){
        //ESTO ES LO QUE PASA SI EDITAMOS LA NOTA DE CUAT1 y CUAT2
        var fecha_inscripcion = cell.getData().fecha;
        var fecha_cuat1 = cell.getData().fechacuat1;
        var fecha_cuat2 = cell.getData().fechacuat2;

        if (fecha_inscripcion > fecha_cuat1 && fecha_inscripcion > fecha_cuat2){
            
            cell.restoreOldValue();//restaura el valor anterior
            cell.getElement().style.color ='#FF0000';
            cell.getElement().style.backgroundColor ='#FFFFFF';
           // alert("La fecha de inscripcion no puede ser posterior a las fechas de cuatrimestre!");
           //Tuve que hacer esta funcion en header1_must_include porque la mierda del weetalert no funciona dentro de tabulator
           alertaPersonalizada('Atención', 'La fecha de inscripcion no puede ser posterior a las fechas de cuatrimestre!', 'warning');
            
                        
        }else{
            xmlhttp();
        }



    }else if(col == "ano_lectivo"){
        xmlhttp();
    }else{
        if(cellValue == ''){
            cell.restoreOldValue();//restaura el valor anterior
            //Le quito el color rojo de la celda
            cell.getElement().style.color ='#000000';
            cell.getElement().style.backgroundColor ='#FFFFFF';
            

        }else if(cellValue == '0000-00-00'){            
           alert(cellValue);

        }else {
            xmlhttp();
            
        }
    }

  
});


//Aca va el codigo para cuando se editan las celdas de la tabla acreditacion.
table_acre.on("cellEdited", function(cell){
    //cell - cell component
    var col = cell.getColumn().getField();
    var cellValue = cell.getValue();
    var id = cell.getData().id;    

    //funcion ajax para enviar los datos al crud
        function xmlhttp (){
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {                            
                        //alert("Valor editado correctamente!")
                        //window.location.reload()
                        cell.getElement().style.color ='#ffffff';
                        cell.getElement().style.backgroundColor ='#EE1010';
                    }
                };
                xmlhttp.open("GET","../crud/update_acreditacion.php?id="+id+"&col="+col+"&value="+cellValue,true);
                xmlhttp.send();


        } 

    if (col == "condicion") {        
            alert("Hay que seleccionar una condicion...");
                  
    }else{
        xmlhttp();
    }

});



//Aca va el codigo para cuando se editan las celdas de la tabla equivalencias.
/*
table_equi.on("cellEdited", function(cell){
    //cell - cell component
    var col = cell.getColumn().getField();
    var cellValue = cell.getValue();
    var id = cell.getData().id;

    cell.getElement().style.color ='#ffffff';
    cell.getElement().style.backgroundColor ='#EE1010';

    //funcion ajax para enviar los datos al crud
        function xmlhttp (){
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {                            
                        //alert("Valor editado correctamente!")
                        //window.location.reload()
                    }
                };
                xmlhttp.open("GET","../crud/update_equivalencias.php?id="+id+"&col="+col+"&value="+cellValue,true);
                xmlhttp.send();
        } 


    if (col == "fecha_aprobacion") {
        xmlhttp();       
    }


    if (col == "institucion") {
        xmlhttp();       
    }

    if (col == "nota") {
        xmlhttp();       
    }

    if (col == "libro") {
        xmlhttp();       
    }

    if (col == "folio") {
        xmlhttp();       
    }
    

});
*/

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
    //data:jsonfinales,
    ajaxURL: "../ajax/ficha_legajo.php",
    ajaxConfig:"POST", //ajax HTTP request type
    ajaxParams: {id:id, control:"tablaFinales"},  
    height: 380,
    layout:"fitData",
    resizableColumns:true,
    pagination:"local",
    paginationSize:10,
    paginationSizeSelector:[12, 25, 35],
    columns:[
       // {title:"id", field:"condicion", width:20},
        {title:"Condicion", field:"condi", minWidth:120},
        {title:"Promueve con", field:"nota", minWidth:100},
        {title:"Materia", field:"materia", formatter:"html", minWidth:150},
        {title:"Cuat 1", field:"cuat1", minWidth:70},
        {title:"Cuat 2", field:"cuat2", minWidth:70},        
        // {title:"Promedio", width:100, 
        //  formatter:
        //     function(row){                
        //         cuat1 = new Number(row.getData().cuat1);
        //         cuat2 = new Number(row.getData().cuat2);
        //         prom = (cuat1 + cuat2) / 2;
        //         return prom;
        //     },
        // },

        {title:"Recup", field:"recup", minWidth:70}, 
        {title:"FINAL", minWidth:110, formatter:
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




// TABLA PARA ELIMINAR MATERIAS -------------------------------------------------------------------
//Generate print icon
var iconDelete = function(cell, formatterParams){ //plain text value
    return "<i class='fa fa-trash'></i>";
};

var table = new Tabulator("#tabuDeleteMat", {
  //data:datatable,
    ajaxURL: "../ajax/ficha_legajo.php",
    ajaxConfig:"POST", //ajax HTTP request type
    ajaxParams: {id:id, control:"tablaDelete"},
    height: 380,
    layout:"fitData",
    resizableColumns:true,
    pagination:"local",
    paginationSize:10,
    paginationSizeSelector:[10, 20, 35, 45],
    columns:[
       // {title:"id de cuatrimestre", field:"id"},
        {title:"Materia", field:"materia", formatter:"html", minWidth:150},
        {title:"Carrera", field:"carrera", formatter:"html", minWidth:120},
        {title:"", formatter:iconDelete, minWidth:50, hozAlign:"center", headerSort:false, cellClick:function(e, cell){
                                          var idcuat = cell.getRow().getData().idcuat;
                                          var idmat = cell.getRow().getData().idmat;

                                          Swal.fire({
                                            title: 'Eliminar la materia??',
                                            showDenyButton: true,
                                            showCancelButton: true,
                                            confirmButtonText: 'Eliminar',
                                            denyButtonText: `No Eliminar!`,
                                          }).then((result) => {
                                            /* Read more about isConfirmed, isDenied below */
                                            if (result.isConfirmed) {
                                                var xmlhttp = new XMLHttpRequest();
                                                xmlhttp.onreadystatechange = function() {
                                                if (this.readyState == 4 && this.status == 200) {
                                                //alert("Accion realizada con exito");
                                                cell.getRow().delete();                                                
                                                }
                                                };
                                                xmlhttp.open("GET","../crud/eliminar_materia.php?idcuat="+idcuat+"&alumno="+id+"&idmat="+idmat,true);
                                                xmlhttp.send();

                                              Swal.fire('Materia Eliminada!', '', 'success')
                                            } else if (result.isDenied) {
                                              Swal.fire('Materia no eliminada', '', 'info')
                                            }
                                          }) 
                                        }
        },
    ],
});


// CON ESTO SE GUARDA EN UNA COOKIE EL DATO PARA SABER SI SE CERRARON LAS ALERTAS DE LA FICHA LEGAJO. SI SE CERRARON, ENTONCES NO LAS VA A VOLVER A MOSTRAR.


  // Obtén una lista de todos los elementos con la clase "alert-dismissible"
  const alerts = document.querySelectorAll('.alert-dismissible');

  // Función para ocultar una alerta
  function hideAlert(alertElement) {
    if (alertElement) {
      alertElement.style.display = 'none';
    }
  }

  // Recorre cada alerta y agrega un listener a cada una
  alerts.forEach((alert) => {
    alert.addEventListener('closed.bs.alert', function () {
      // Al cerrar una alerta, oculta la alerta
      hideAlert(alert);
      // Almacena el estado en el almacenamiento local
      const alertId = alert.getAttribute('id');
      localStorage.setItem(`${alertId}Closed`, 'true');
    });

    // Verifica el estado de cada alerta y ocúltala si está cerrada
    const alertId = alert.getAttribute('id');
    if (localStorage.getItem(`${alertId}Closed`) === 'true') {
      hideAlert(alert);
    }
  });


