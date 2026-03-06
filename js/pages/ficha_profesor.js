//al cargar la pagina se oculta la tabla de materias asignadas
$('#tabla_materias').hide();
$('#btn_enviar').hide();



//MODAL EDICION PROFESORES ---------------------------------
var modal = new tingle.modal({
    footer: true,
    stickyFooter: false,
    closeMethods: ['overlay', 'button', 'escape'],
    closeLabel: "Close",
    cssClass: ['custom-class-1', 'custom-class-2'],
    onOpen: function() {
        //console.log('modal open');
    },
    onClose: function() {
        //console.log('modal closed');
    },
    beforeClose: function() {
        // here's goes some logic
        // e.g. save content before closing the modal
        return true; // close the modal
        return false; // nothing happens
    }
});//------------------------------------------------------


//MODAL SIMPLE  ------------------------------------------
var modalSimple = new tingle.modal({
    footer: false,
    stickyFooter: false,
    closeMethods: ['overlay', 'button', 'escape'],
    closeLabel: "Cerrar",
    cssClass: ['custom-class-1', 'custom-class-2'],
    onOpen: function() {
       // console.log('modal open');
    },
    onClose: function() {
        //console.log('modal closed');
    },
    beforeClose: function() {
        // here's goes some logic
        // e.g. save content before closing the modal
        return true; // close the modal
        return false; // nothing happens
    }
});//------------------------------------------------------

modal.setContent(content);

// BOTON AZUL
/*modal.addFooterBtn('Button label', 'tingle-btn tingle-btn--primary', function() {
    // here goes some logic
    // Envía el formulario
    form_prof.submit();
    modal.close();
});
*/

// BOTONO ROJO
modal.addFooterBtn('Guardar los cambios', 'tingle-btn tingle-btn--danger', function() {
    // here goes some logic
    // Obtén el elemento del formulario por su id
    var formulario = document.getElementById("form_prof");
    var checkbox = document.getElementById("flexCheckDefault");

    if (checkbox.checked) {
      // Realiza la acción si el checkbox está marcado
      console.log("El checkbox ha sido marcado");
      // Aquí puedes agregar tu lógica o acciones adicionales
      // Crea un objeto FormData para recolectar los datos del formulario
      var formData = new FormData(formulario);// Construir un objeto JavaScript con los pares clave-valor de formData
      const formDataObj = {};
      formData.forEach(function(value, key) {
        formDataObj[key] = value;
      });
      const formDataJson = JSON.stringify(formDataObj);
    //alert(formDataJson);
     // Realiza la solicitud AJAX     
     $.ajax({
      url: "../crud/update_profesor.php",
      type: "POST",
      contentType: "application/json",
      processData: false,
      data: formDataJson,
      success: function(response) {
        modal.close();
        checkbox.checked = false;
        modalSimple.setContent('<p class="mb-3">Proceso realizado correctamente!</p><button type="button" class="btn btn-primary" onclick="modalSimple.close(); location.reload();">Aceptar</button>');
        modalSimple.open();
        },
          error: function(xhr, status, error) {
          // Ocurrió un error durante la solicitud
          console.error("Error en la solicitud. Código de estado: " + xhr.status);
        }
      });

      } else {
      // Realiza la acción si el checkbox no está marcado
        modalSimple.setContent('<h2>Debes activar la casilla de verificación</h2><button type="button" class="btn btn-primary" onclick="modalSimple.close()">Cerrar</button>');
        modalSimple.open();
      }

    
  
    //modal.close();
});

// BOTON CANCELAR
modal.addFooterBtn('Cancelar', 'tingle-btn tingle-btn--primary', function() {
    // here goes some logic
    modal.close();
});
//BOTON EDITAR
document.getElementById("btn_editar").addEventListener("click", function(){  
  // open modal
  modal.open();
});



 //custom formatter definition
 var showIcon = function(cell, formatterParams, onRendered){ 
      return "<i class='fas fa-trash' style='color:red'></i>";
    };


var rowselect = '';

//let selected = null;
let idmat = null;

//TABLA MATERIAS PROFESOR
var table = new Tabulator("#tabuProfeMat", {
    ajaxURL:"../ajax/profile_profesor.php", //ajax URL
    ajaxConfig:"POST", //ajax HTTP request type
    ajaxParams: {idProf:idProf, control:"ProfeMat"},
    layout:"fitColumns",
    minHeight:"311px",
    selectableRows:true,
    selectableRowsRangeMode:"click",
    pagination:"local",
    paginationSize:10,
    paginationSizeSelector:[10, 20, 30, true],

     columns:[
        {title:"Materia", field:"materia", formatter:"html", headerFilter:true},
        {title:"Carrera", field:"carrera", formatter:"html", headerFilter:true},
        {title:"Condición", field:"condicion_rol", width:95, formatter:function(cell){
            var val = cell.getValue();
            return val === 'Sustituto' ? '<span class="badge bg-warning text-dark">Sustituto</span>' : (val === 'Titular' ? '<span class="badge bg-primary">Titular</span>' : (val || '—'));
        }},
        {title:"Fecha asignación", field:"fecha_asignacion", width:220, formatter:function(cell){
            var row = cell.getRow().getData();
            var val = cell.getValue();
            var fechaHasta = row.fecha_hasta;
            var fmt = function(v) {
                if (!v || v === '' || v === null) return null;
                var d = new Date(v + 'T00:00:00');
                if (isNaN(d.getTime())) return v;
                var dd = ('0' + d.getDate()).slice(-2);
                var mm = ('0' + (d.getMonth() + 1)).slice(-2);
                var aaaa = d.getFullYear();
                return dd + '/' + mm + '/' + aaaa;
            };
            var desde = fmt(val);
            if (!desde) return '—';
            if (row.condicion_rol === 'Sustituto' && fechaHasta) {
                var hasta = fmt(fechaHasta);
                return hasta ? desde + ' a ' + hasta : desde;
            }
            if (row.condicion_rol === 'Sustituto' && !fechaHasta) return desde + ' (vigente)';
            return desde;
        }},
        {title:"", field:"idProfMat", width:50, hozAlign:"center", formatter:function(cell){
            var idProfMat = cell.getValue();
            if (!idProfMat) return '—';
            return "<i class='fas fa-trash' style='color:red; cursor:pointer' title='Eliminar materia'></i>";
        }, cellClick:function(e, cell){
            e.stopPropagation();
            var idProfMat = cell.getValue();
            if (!idProfMat || !confirm("¿Eliminar esta materia del profesor?")) return;
            $.get("../xmlhttp/borrar_materia_profesor.php?rowid=" + idProfMat, function(){
                table.replaceData();
            }).fail(function(){ alert("Error al eliminar."); });
        }},
    ],

});

table.on("rowClick", function(e, row){
    //e - the click event object
    //row - row component
    idmat = row.getData().idMat;
    //alert(selected);


    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {

        // const respuesta = this.responseText;

       //  document.getElementById("txtHint").innerText = respuesta;

        const sample = this.responseText; //ACA GUARDO LA RESPUESTA EN LA VARIABLE SAMPLE  
        //var substr = sample.substring(sample.indexOf('<aca>'));//ESTO ELIMINA TODO EL TEXTO ANTERIOR AL TAG aca
        //document.getElementById("getData").innerHTML = substr; //ESTO IMPRIME EL RESULTADO EN HTML
   		
   		//var datos = document.getElementById("responseData").innerHTML;
   		//var datos = $("#responseData").innerHTML;
   		//$('#getData').hide();
        //parse json
        var data = JSON.parse(sample);
   		tablaAlum.setData(data);


      }
    };
    xmlhttp.open("GET","../ajax/profile_profesor.php?idmat="+idmat+"&control=alumnoMateria"+"&idProf="+idProf,true);
    xmlhttp.send();
});

//TABLA ALUMNOS MATERIA -------------------------------------------------------------------------------------------------------------
var tablaAlum = new Tabulator("#table-alumnos", {
    data:[],
    layout:"fitColumns",
    minHeight:"311px",
    placeholder:"No hay Datos",
    selectable:true, //make rows selectable
    selectablePersistence:false,
    selectableRangeMode:"click",
    selectableRollingSelection:false,
    pagination:"local",
    paginationSize:6,
    paginationSizeSelector:[6, 8, 10, true],
      columns:[
        {title:"id", field:"id", width:50},
        {title:"Nombre y Apellido", field:"nombre_completo", formatter:"html", headerFilter:true},
        {title:"DNI", field:"dni", formatter:"html", headerFilter:true},
     ],
});

//EVENTO CLICK PARA LA TABLA DE ALUMNOS
tablaAlum.on("rowClick", function(e, row){
    //e - the click event object
    //row - row component
    idSelected = row.getData().id;

    $.ajax({
    url:'../ajax/profile_profesor.php',
    method:'POST',
    data:{id:idSelected, control:"t_cuat", idmat:idmat},
    success:function(data)
    {
        
        data = JSON.parse(data);
        //alert(data);
        table_cuat.setData(data);
    }
    });

});

//EVENTO DOBLE CLICK: ir a ficha legajo del alumno
tablaAlum.on("rowDblClick", function(e, row){
    var idAlumno = row.getData().id;
    if (idAlumno) {
        window.location.href = "ficha_legajo.php?id=" + idAlumno;
    }
});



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
    
    //input.addEventListener("blur", cancel);
    input.addEventListener("blur", onChange);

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



//TABLA CUATRIMESTRES
var table_cuat = new Tabulator("#tabla_cuatrimestres", {
    //ajaxURL: "../ajax/ficha_legajo.php?id="+id+"&control=tablaPrincipal",
    //ajaxURL: "../ajax/ficha_legajo.php",
    //ajaxConfig:"POST", //ajax HTTP request type
    //ajaxParams: {id:id, control:"t_cuat"},
    data:[],
    placeholder:"No hay Datos",
    layout:"fitColumns",
    minHeight:"311px",
    rowContextMenu: [
        { label: "<span class='tabulator-menu-titulo'>Acciones</span>", disabled: true },
        { separator: true },
        {
            label: "<i class='fas fa-user-graduate'></i> Ver Legajo",
            action: function(e, row) {
                var idAlumno = idSelected;
                if (idAlumno) {
                    window.location.href = "ficha_legajo.php?id=" + idAlumno;
                }
            }
        }
    ],
    //pagination:"local",
    //paginationSize:12,
    //paginationSizeSelector:[12, 24, 36, true],
    //selectable:true, //make rows selectable
    //selectableRangeMode:"click",
    columnDefaults:{
        tooltip:function(e, cell, onRendered){
            //e - mouseover event
            //cell - cell component
            //onRendered - onRendered callback registration function
            
            var el = document.createElement("div");
            el.style.backgroundColor = "#898EF5";
            el.style.color = "#fff";
            el.innerText = cell.getColumn().getField() + " - " + cell.getValue(); //return cells "field - value";
            
            return el; 
        },
    },
    columns:[
        {title:"id", field:"id", width:50},
        {title:"Fecha Inscripcion", field:"fecha", formatter:"datetime", headerFilter:"input", width:150, formatterParams:{
            inputFormat:"yyyy-MM-dd",
            outputFormat:"dd/MM/yyyy",
            invalidPlaceholder:"(no establecida)",
            }},
        //{title:"Carrera", field:"carrera", formatter:"html", headerFilter:"input"},
        //{title:"Materia", field:"materia", formatter:"html", headerFilter:"input"},        
        {title:"Año", field:"anio", headerFilter:"input", width:100},
        {title:"Division", field:"division", headerHozAlign:"center", editor: "list", width:100, editorParams:{ 
            values:["u", "a", "b"],  
            }, 
        },
        {title:"Condición", field:"condicion", width:135},
        //{title:"Profesor", field:"profesor"},       
        {title:"Fecha Cuat1", field:"fechacuat1", editor:dateEditor, width:120, formatter:"datetime", formatterParams:{
            inputFormat:"yyyy-MM-dd",
            outputFormat:"dd/MM/yyyy",
            invalidPlaceholder:"(no establecida)",
            }},
        {title:"Cuat1", field:"cuat1", editor:"input", width:100},
        {title:"Fecha Cuat2", field:"fechacuat2", editor:dateEditor, width:120, formatter:"datetime", formatterParams:{
            inputFormat:"yyyy-MM-dd",
            outputFormat:"dd/MM/yyyy",
            invalidPlaceholder:"(no establecida)",
            }},
        {title:"Cuat2", field:"cuat2", editor:"input", width:100},
        {title:"Fecha Recup", field:"fecharecup", editor:dateEditor, formatter:"datetime", width:120, formatterParams:{
            inputFormat:"yyyy-MM-dd",
            outputFormat:"dd/MM/yyyy",
            invalidPlaceholder:"(no establecida)",
            }},
        {title:"Recup", field:"recup", editor:"input", width:100},

    ],
});
//FIN TABLA CUATRIMESTRES


//Aca va el codigo para cuando se editan las celdas de la tabla cuatrimestres. Tambien funciona con los selects
table_cuat.on("cellEdited", function(cell){
    //cell - cell component
    var col = cell.getColumn().getField(); //COLUMNA
    var cellValue = cell.getValue();//ESTE ES EL ID DE CONDICION AL SELECIONAR UNA OPCION DEL SELECT DE CONDICION
    var id = cell.getData().id; //ESTE ES EL ID DE LA FILA DE CUATRIMESTRES
    //alert(cellValue);

    
    
    //funcion ajax para enviar los datos al crud
        function xmlhttp (){
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {                            
                        //alert("Valor editado correctamente!")
                        //window.location.reload();
                        cell.getElement().style.color ='#ffffff';
                        cell.getElement().style.backgroundColor ='#EE1010';               
                    }
                };
                xmlhttp.open("GET","../crud/update_cuatrimestre.php?id="+id+"&col="+col+"&value="+cellValue,true);
                xmlhttp.send();
        }


     if(col == "fechacuat1" || col == "fechacuat2" || col == "fecharecup"){
        if(cellValue == ''){
            cellValue = '0000-00-00';
            xmlhttp();
        }else{
            xmlhttp();
        }
        

    }else{
        xmlhttp();
    }
    
  
});



