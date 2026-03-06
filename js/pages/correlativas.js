

// AL CARGAR LA PAGINA ESTO OCULTA -----------------------------------------------------------------
window.onload = function() {
    document.getElementById('ocultar').style.display = 'none';
    //document.getElementById('tabuMat').style.display = 'none';
    document.getElementById('llenarMaterias').style.display = 'none';
    document.getElementById('btnEstablecer').style.display = 'none';    
 };

 const pass = 4724;
 let pin = null;
 


 // 1º  -   CARRERA  ---------------------------------------------------------------------------------------------------------------
 
       function showCarrera(){
 
       var selectCarrera = document.getElementById("selectCarrera").value;      
 
      var xmlhttp = new XMLHttpRequest();
       xmlhttp.onreadystatechange = function() {
         if (this.readyState == 4 && this.status == 200) {
         
         const sample = this.responseText;
         var idx = sample.indexOf('<aca>');
         var substr = idx !== -1 ? sample.substring(idx + 5) : '';
         document.getElementById("llenarAnios").innerHTML = substr;

         var selAnio = document.getElementById("materiasAnios");
         if (selAnio) {
           selAnio.onchange = function() { showAnio(); };
         }
       }
     };
     xmlhttp.open("GET","../xmlhttp/xmlhttp_anio.php?q="+selectCarrera,true);
     xmlhttp.send();
 
     }
 
 
 // 2º - AÑOS --------------------------------------------------------------------------------------------------------------
 
 function showAnio(str) {
         
       var selectAnio = $("#materiasAnios").val();
       var selectCarrera = $("#selectCarrera").val();      
      
       var xmlhttp = new XMLHttpRequest();
       xmlhttp.onreadystatechange = function() {
         if (this.readyState == 4 && this.status == 200) {
         
         const sample = this.responseText; //ACA GUARDO LA RESPUESTA EN LA VARIABLE SAMPLE  
         var idx = sample.indexOf('<aca>');
         var substr = idx !== -1 ? sample.substring(idx + 5) : '';
         document.getElementById("llenarMaterias").innerHTML = substr;
         
         var respEl = document.getElementById("response");
         var datos = [];
         if (respEl) {
           var jsonStr = respEl.textContent || respEl.innerText || respEl.innerHTML || '';
           try { datos = jsonStr ? JSON.parse(jsonStr) : []; } catch (e) {}
         }
         tablemat.setData(datos);
 
         //$('#tabuMat').show();
         //$('#response').hide();
         //document.getElementById('tabuMat').style.display = 'block';
         document.getElementById('response').style.display = 'none';
         document.getElementById('btnEstablecer').style.display = 'block';
 
 
 
       }
     };
     xmlhttp.open("GET","../xmlhttp/xmlhttp_inscripcion_materia.php?anio="+selectAnio+"&carrera="+selectCarrera,true);
     xmlhttp.send();
 
     };
 
 
 
 //TABLA MATERIAS  ---------------------------------------------------------------------------------------------
 var tablemat = new Tabulator("#tabuMat", {
     data:[],
     layout:"fitDataStretch",
     minHeight:100,
     selectable:1,    
     //autoColumns:true,
     columns:[
        // {title:"id", field:"id"},
         {title:"Materias", field:"materia", width:"200", formatter:"html"},
     ],
 
 });
 
 
 tablemat.on("rowClick", function(e, row){      
     tablemat.deselectRow();
     row.select();
     document.getElementById("materia").value = row.getData().id; 
     document.getElementById("label").value = row.getData().materia;
 });
 
 //Boton Establecer Materia
 document.getElementById("setMateria").addEventListener("click", function(){
     document.getElementById("sendMateria").value = document.getElementById("materia").value; 
     document.getElementById("sendNombreMateria").value = document.getElementById("label").value; 
     //Al label del input del form le asigno el valor del label de la materia seleccionada
     
 
 });
 
 //Boton Establecer Correlativa
 document.getElementById("setCorrelativa").addEventListener("click", function(){
     document.getElementById("sendCorrelativa").value = document.getElementById("materia").value; 
     document.getElementById("sendNombreCorrelativa").value = document.getElementById("label").value;
 
 });
 
 
//Funcion para mostrar el Alert del Input del Pin. Lo uso en el boton Enviar Formulario
function AlertInput(){
    Swal.fire({
        title: 'Ingrese el PIN de autorización',
        html: '<input id="swal-input1" class="swal2-input">',
        focusConfirm: false,
        preConfirm: () => {
            pin = document.getElementById('swal-input1').value;
            if (pin == pass) {
            document.getElementById("enviar").submit();
            //Swal.fire('Datos enviados correctamente');
            } else {
            Swal.fire('PIN incorrecto');
            }
        }
    });
}
 
 //Boton Enviar Formulario
 document.getElementById("enviarDatos").addEventListener("click", function(){
     var send = document.getElementById("sendMateria").value;
     var send2 = document.getElementById("sendCorrelativa").value;

     // Obtener un valor de sessionStorage. Si no existe, se devuelve null
    let savedPin = sessionStorage.getItem('savedPin');
    pin = savedPin;

     if (send == 0 || send2 == 0){
         //alert("Falta completar la materia o la correlativa");
         Swal.fire('Falta completar la materia o la correlativa');
        }else{
            if(pin == null){            
                AlertInput();            
            }else{
                if (pin == pass) {
                    document.getElementById("enviar").submit();
                    //Swal.fire('Datos enviados correctamente');
                }else{
                    AlertInput();
                }
            }        
         
        } 
 });
 
 
 //Generate print icon
 var printIcon = function(cell, formatterParams){ //plain text value
     return "<i class='fa fa-trash' style='color:red;'></i>";
 };
 

 //TABLA CORRELATIVAS
 var correlativas = new Tabulator("#tablaCorrelativas", {
     ajaxURL:"../ajax/correlativas.php",
     layout:"fitDataStretch",
     minHeight:240,
     pagination:"local",
     paginationSize:10,
     paginationSizeSelector:[10, 20, 30, true],
 
     columns:[
         //{title:"id", field:"mate"},
         {title:"Materia", field:"Materia1", headerFilter:true, headerFilterPlaceholder:"Buscar por materia"},
         {title:"Año", field:"anio", cssClass:"blue-background"},
         {title:"Carrera", field:"carrera1", formatter:"html", cssClass:"blue-background", headerFilter:true, headerFilterPlaceholder:"Buscar por Carrera"},
         //{title:"id", field:"corre"},
         {title:"Correlativa", field:"correlativa", headerFilter:true, headerFilterPlaceholder:"Buscar por correlativa"},
         {title:"Año", field:"Año"},
         {title:"Carrera Correlativa", field:"carrera2", formatter:"html", headerFilter:true, headerFilterPlaceholder:"Buscar por Carrera"},
         //{title:"Carrera", field:"carrera", formatter:"html"},
         {formatter:printIcon, width:10, hozAlign:"center", cellClick:function(e, cell){
             //var pass="4724";

             Swal.fire({
                title: 'Ingrese el PIN de autorización',
                html: '<input id="swal-input1" class="swal2-input">',
                focusConfirm: false,
                preConfirm: () => {
                    pin = document.getElementById('swal-input1').value;
                    if (pin == pass) {
                        var id_correlativa = cell.getRow().getData().id ;
                        var xmlhttp = new XMLHttpRequest();
                        xmlhttp.onreadystatechange = function() {
                            if (this.readyState == 4 && this.status == 200) {
                                location.reload(); //Refresca la pagina
                            }
                        };
                        xmlhttp.open("GET","../crud/eliminar_correlativa.php?id="+id_correlativa,true);
                        xmlhttp.send();
                        //Swal.fire('Datos enviados correctamente');
                    } else {
                        Swal.fire('PIN incorrecto');
                    }
                }
            });
             
             
             
            }
         },
     ],
 });
 
 function asignarPin() {
    // Obtener el valor del PIN ingresado
    var pinInput = document.getElementById("pinInput");
    pin = pinInput.value;
    if(pin != ""){
        console.log("El PIN ingresado es: " + pin);
        // Guardar el PIN en sessionStorage
        sessionStorage.setItem('savedPin', pin); 
    }else{
        Swal.fire('Atención!','Debe ingresar un PIN','error');
    }
    pinInput.value = '';  
  }

  //Listener del boton btnReset "Activar el Pin de bloqueo"
    document.getElementById("btnReset").addEventListener("click", function(){
        // Eliminar el PIN de sessionStorage
        sessionStorage.removeItem('savedPin');
        // Eliminar el PIN del input
        document.getElementById("pinInput").value = '';
        Swal.fire('Genial!','PIN Activado correctamente','success');     

        
    });

