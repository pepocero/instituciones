<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$dni = $user->data()->username;
$instId = getInstitucionIdForRead();
$profesor = $db->query("SELECT * FROM aa_profesores WHERE dni = ? AND institucion_id = ?", [$dni, $instId])->results(); 

        foreach($profesor as $record){
            $id_profesor = $record->id;
            $getNombre = $record->nombre; 
            $getApellido = $record->apellido; 
            $nombreApellido = $getApellido.", ".$getNombre;
            $getDni = $record->dni; 
            $getCuil = $record->cuil;
            $getFecha = $record->fecha_nac; 
            $getTelefono = $record->telefono; 
            $getCelular = $record->celular;
            $getDireccion = $record->direccion;
            $getC_nacimiento = $record->c_nacimiento;
            $getCP= $record->cp;
            $getC_residencia = $record->c_residencia;
            $getEmail = $record->email;
            $getSexo = $record->sexo;
            $imagen = $record->imagen;
        }
   
    $imagen = str_replace('../', '', $imagen);
    $imagen = "../../".$imagen;

 
?>

<link rel="stylesheet" type="text/css" href="../../css/custom.css">

<!-- Agregar css de foto de perfil -->
<link rel="stylesheet" type="text/css" href="../../css/profile.css">

<!-- Agrego el Cropper -->
<link rel="stylesheet" href="https://unpkg.com/dropzone/dist/dropzone.css" />
<link href="https://unpkg.com/cropperjs/dist/cropper.css" rel="stylesheet"/>		
<script src="https://unpkg.com/cropperjs"></script>

<?php

if(hasPerm([4],$user->data()->id)){ 
    //echo "Tienes permiso de Profesor. User Id: ".$user->data()->id;
    //$existe = $db->query("SELECT dni FROM aa_profesores WHERE dni = ?", [$dni])->count(); 

    //si la consulta de profesor esta vacia es porque no hay una ficha generada para ese dni
    if($id_profesor == 0){ ?>




        <div style='height: 7rem;'></div>
        <div class='container col-6 d-flex flex-column justify-content-center'>
        <div class='alert alert-primary text-center fw-bold fs-2'>DNI: ".$dni."</div>
        <div class='alert alert-danger text-center fw-bold'>No existe ningún profesor con este DNI generado en el sistema. En administracion le tienen que generar una ficha legajo de profesor que contenga este DNI</div>
        echo "</div>

   <?php }else{ 
        //si la consulta de profesor no esta vacia es porque hay una ficha generada para ese dni
        ?>


        <!-- NUEVO CARD PROFILE ----------------------------------------------------------------------------------------------------->
<!-- NUEVO CARD PROFILE ----------------------------------------------------------------------------------------------------->
<div class="container col d-flex flex-column justify-content-center">
    <ul class="ul-cards">
        <li style="--accent-color: #68AFFF">
          <div class="icon">
            <!-- FOTO DE PERFIL -->    
            <div class="image_area">              
                    <form method="post">
                      <label for="upload_image">                      
                        <img src="<?php echo $imagen; ?>" id="uploaded_image" onerror="this.src='../../images/user.png'">                       
                        <input type="file" name="image" class="image" id="upload_image" style="display:none" accept="image/png, image/gif, image/jpeg"/>	
                      </label>                      
                    </form>
                  </div>			    
            <!-- FIN FOTO DE PERFIL -->   
          </div>

          <div class="title"><?php echo $nombreApellido; ?> </div>
          <div class="content">
          <ul class="list-group list-group-horizontal col d-flex flex-row">                
                <li class="list-group-item"><strong>DNI:</strong>  <?php echo $getDni; ?></li>
                <li class="list-group-item"><strong>CUIL:</strong>  <?php echo $getCuil; ?></li>
                <li class="list-group-item"><strong>Ciudad de Nacimiento: </strong> <?php echo $getC_nacimiento; ?></li>
                <li class="list-group-item"><strong>Ciudad de Residencia: </strong> <?php echo $getC_residencia; ?></li>
                <li class="list-group-item"><strong>Código Postal: </strong> <?php echo $getCP; ?></li>
                <li class="list-group-item"><strong>Dirección de Residencia:</strong> <?php echo $getDireccion; ?></li>
                <li class="list-group-item"><strong>Teléfono:  </strong><?php echo $getTelefono; ?></li>
              <!--   <li class="list-group-item"><strong>Teléfono de Contacto:</strong> <?php //echo $getTelefono_contacto; ?></li> -->
              <!--  <li class="list-group-item"><strong>Vínculo del Contacto: </strong> <?php //echo $getVinculo; ?></li> -->
                <li class="list-group-item"><strong>Email:</strong> <?php echo $getEmail; ?></li>
            </ul>
            <div class="container d-flex flex-column justify-content-center" style="width: 30%;">
              <button id="btn_editar" class="btn buton_edit">Editar</button>
            </div>
            
          
          </div>
        </li>
      </ul>
  </div>

<div style='height: 3rem;'></div>

  <!--require php modal -->
<?php require_once '../../modales/modal_cambiar_foto.php'; ?>


        <div class='container col-6 d-flex flex-column justify-content-center'>
            <div class='alert text-center fw-bold fs-4' style="background-color: #221D6E; color:#ffffff;"> MATERIAS DEL PROFESOR</div>
            <div id='tabuProfeMat'></div>
        </div>

        
        
        <div style='height: 2rem;'></div>
        <div class='container col-6 d-flex flex-column justify-content-center'>
            <div class='alert text-center fw-bold fs-4'style="background-color: #190EB6; color:#ffffff;"> ALUMNOS DE LA MATERIA SELECCIONADA</div>
            <div id='table-alumnos'></div>
        </div>
        
        

        <div style='height: 2rem;'></div>
            <div class='container col-10 d-flex flex-column justify-content-center'>
            <div class='alert text-center fw-bold fs-4' style="background-color: #5247F7; color:#ffffff;"> FICHA LEGAJO DEL ALUMNO SELECCIONADO</div>
            <div id='tabla_cuatrimestres'></div>
        </div>     
        

        <div style='height: 27rem;'></div>


<?php } 

   }else{ ?>
    <div class='container col-6 d-flex flex-column justify-content-center'>
        <div class='alert alert-danger text-center fw-bold fs-4'> NO TIENES PERMISOS PARA ACCEDER A ESTA AREA</div>
    </div>
<?php } ?>




<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>

<script>
    const idProf = <?php echo $id_profesor; ?>;
    const id = <?php echo $id_profesor; ?>;
    

    //let selected = null;
    let idmat = null;

//TABLA MATERIAS PROFESOR
var table = new Tabulator("#tabuProfeMat", {
    ajaxURL:"../../ajax/profile_profesor.php", //ajax URL
    ajaxConfig:"POST", //ajax HTTP request type
    ajaxParams: {idProf:idProf, control:"ProfeMat"},
    layout:"fitColumns",
    selectable:true, //make rows selectable
    selectablePersistence:false,
    selectableRangeMode:"click",
    selectableRollingSelection:false,
    pagination:"local",
    paginationSize:10,
    paginationSizeSelector:[10, 20, 30, true],

     columns:[
        {title:"id", field:"idMat", width:50},
        {title:"Materia", field:"materia", formatter:"html", headerFilter:true},
        {title:"Carrera", field:"carrera", formatter:"html", headerFilter:true},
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
    xmlhttp.open("GET","../../ajax/profile_profesor.php?idmat="+idmat+"&control=alumnoMateria"+"&idProf="+idProf,true);
    xmlhttp.send();
});

//TABLA ALUMNOS MATERIA -------------------------------------------------------------------------------------------------------------
var tablaAlum = new Tabulator("#table-alumnos", {
    data:[],
    layout:"fitColumns",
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
    url:'../../ajax/profile_profesor.php',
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
                xmlhttp.open("GET","../../crud/update_cuatrimestre.php?id="+id+"&col="+col+"&value="+cellValue,true);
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

</script>

<script src="<?=$us_url_root?>js/photo_prof.js"></script>



