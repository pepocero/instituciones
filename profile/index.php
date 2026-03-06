<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';

if (!securePage($_SERVER['PHP_SELF'])){die();}


$tiempo = time();
//echo hasPerm([1]);

//dealing with if the user is logged in

if ($user->isLoggedIn() || !$user->isLoggedIn() && !hasPerm(2)) {

    if (($settings->site_offline == 1) && (!in_array($user->data()->id, $master_account)) && ($currentPage != 'login.php') && ($currentPage != 'maintenance.php')) {

        $user->logout();

        logger($user->data()->id, 'Errors', 'Sending to Maint');

        Redirect::to($us_url_root.'users/maintenance.php');

    }

}

    $jsoncuat = 0;
    $jsonfinales = 0;
    $jsonpre = 0;
    $getID = $user->data()->id;

$dni = name_from_id($user->data()->id);
$instId = getInstitucionIdForRead();

$datosAlumno = $db->query("SELECT * FROM aa_alumnos WHERE dni = ? AND institucion_id = ?", [$dni, $instId])->results();
$rowAct = $db->query("SELECT onoff FROM activaciones WHERE page = 'preinscripciones'")->first();
$preinscripciones = (is_object($rowAct) && isset($rowAct->onoff)) ? (int)$rowAct->onoff : 0;
// Decide la clase del botón
$btnClass = $preinscripciones == 1 ? 'btn-danger' : 'btn-secondary disabled';
$btnHref = $preinscripciones == 1 ? '../profile/preinscripcion.php' : '#';

//var_dump($datosAlumno);

if (empty($datosAlumno) && hasPerm([1])) {
    echo "<div style='height: 7rem;'></div>";
    echo "<div class='container col-6 d-flex flex-column justify-content-center'>";
    echo "<div class='alert alert-danger text-center fw-bold'> En administracion le tienen que generar una ficha legajo de alumno "."</div>";
    echo "</div>";
}else {

foreach ($datosAlumno as $record) {
      
       
        $getID = $record->id;
        $getNombre = $record->nombre; 
        $getApellido = $record->apellido; 
        $nombreApellido = $getNombre." ".$getApellido;
        $getDni = $record->dni; 
        $getFecha = $record->fecha_nac; 
        $getTelefono_contacto = $record->telefono_contacto;
        $getVinculo = $record->vinculo; 
        $getTelefono = $record->telefono;
        $getDireccion = $record->direccion;
        $getCP= $record->cp;
        $getEmail = $record->email;
        $getSexo = $record->sexo;
        $getRegular = $record->regular;
        $imagen = $record->imagen;
        $c_nacimiento = $record->c_nacimiento;
        $c_residencia = $record->c_residencia;
    
}






$format = str_replace('/', '-', $getFecha);
$fecha = date("d-m-Y", strtotime($format));



//CONSULTA PARA LA TABLA CUATRIMESTRES
$cuatrimestres = $db->query("SELECT aa_materias.materia, aa_carreras.carrera, concat_ws(' ', aa_profesores.nombre, aa_profesores.apellido) as profesor, aa_cuatrimestres.fechacuat1, aa_cuatrimestres.cuat1, aa_cuatrimestres.fechacuat2, aa_cuatrimestres.cuat2, aa_cuatrimestres.fecharecup, aa_cuatrimestres.recup 
FROM aa_cuatrimestres, aa_carreras, aa_materias, aa_profesores
WHERE alumno = ? AND aa_cuatrimestres.docente = aa_profesores.id AND aa_cuatrimestres.materia = aa_materias.id AND aa_cuatrimestres.carrera = aa_carreras.id
AND aa_cuatrimestres.institucion_id = ? AND aa_carreras.institucion_id = ? AND aa_materias.institucion_id = ? AND aa_profesores.institucion_id = ?", [$getID, $instId, $instId, $instId, $instId])->results();
$jsoncuat = json_encode($cuatrimestres);

//CONSULTA PARA LA TABLA FINALES
$finales = $db->query("SELECT aa_materias.materia, aa_carreras.carrera, aa_acreditacion.escrito, aa_acreditacion.oral, aa_acreditacion.final
FROM aa_acreditacion, aa_carreras, aa_materias
WHERE alumno = ? AND aa_acreditacion.materia = aa_materias.id AND aa_materias.carrera = aa_carreras.id
AND aa_acreditacion.institucion_id = ? AND aa_carreras.institucion_id = ? AND aa_materias.institucion_id = ?", [$getID, $instId, $instId, $instId])->results();
$jsonfinales = json_encode($finales);

//CONSULTA PARA LA TABLA ESTADOS
$preinscripcion = $db->query("SELECT aa_preinscripcion.id, aa_preinscripcion.fecha, aa_preinscripcion.materia AS idmateria, aa_preinscripcion.carrera AS idcarrera, aa_materias.materia, aa_carreras.carrera, aa_preinscripcion.observaciones
                    FROM aa_preinscripcion, aa_materias, aa_carreras
                    WHERE aa_preinscripcion.materia = aa_materias.id AND aa_preinscripcion.carrera = aa_carreras.id AND aa_preinscripcion.alumno = ?
                    AND aa_preinscripcion.institucion_id = ? AND aa_materias.institucion_id = ? AND aa_carreras.institucion_id = ?", [$getID, $instId, $instId, $instId])->results();
$jsonpre = json_encode($preinscripcion);

}




?>

<!-- Agregar css de foto de perfil -->
<link rel="stylesheet" type="text/css" href="../css/profile.css?ts=<?php echo $tiempo; ?>">


<div style="height: 7vh;"></div><!-- Espacio Vertical -->


<?php //COMPRUEBO SI ESTA LOGUEADO Y TIENE PERMISO DE USUARIO
    if(!isAdmin() && (!empty($datosAlumno))){ ?>

 <!-- NUEVO CARD PROFILE ----------------------------------------------------------------------------------------------------->
 <div class="container col d-flex flex-column justify-content-center">
    <ul class="ul-cards">
    <li style="--accent-color: #68AFFF">
          <div class="icon">
            <!-- FOTO DE PERFIL -->    
            <div class="image_area">
                <img src="<?php echo $imagen; ?>" id="uploaded_image" onerror="this.src='../images/user.png'">
            </div>			    
            <!-- FIN FOTO DE PERFIL -->   
          </div>

          <div class="title"><?php echo $nombreApellido; ?> </div>
          <div class="content">
          <ul class="list-group list-group-horizontal col d-flex flex-row">                
                <li class="list-group-item"><strong>DNI:</strong>  <?php echo $getDni; ?></li>
                <li class="list-group-item"><strong>Ciudad de Nacimiento: </strong> <?php echo $c_nacimiento; ?></li>
                <li class="list-group-item"><strong>Ciudad de Residencia: </strong> <?php echo $c_residencia; ?></li>
                <li class="list-group-item"><strong>Código Postal: </strong> <?php echo $getCP; ?></li>
                <li class="list-group-item"><strong>Dirección de Residencia:</strong> <?php echo $getDireccion; ?></li>
                <li class="list-group-item"><strong>Teléfono:  </strong><?php echo $getTelefono; ?></li>
                <li class="list-group-item"><strong>Teléfono de Contacto:</strong> <?php echo $getTelefono_contacto; ?></li>
                <li class="list-group-item"><strong>Vínculo del Contacto: </strong> <?php echo $getVinculo; ?></li>
                <li class="list-group-item"><strong>Email:</strong> <?php echo $getEmail; ?></li>
            </ul>
           
            
          
          </div>      
    <!-- ACCORDION DE DATOS EXTRAS VER COMO LO IMPLEMENTO -->
<!--  <div class="container datos-extras d-flex flex-column justify-content-center">
        <div class="accordion rounded" id="accordionExample">
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
              <button class="accordion-button text-black" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                Ver datos adicionales
              </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample"> 
              <div class="accordion-body">
-->
              <!-- DATOS ADICIONALES -->
              <?php
//                  foreach($campos_adicionales as $extras){
//                    echo "<ul class='list-group list-group-horizontal'>";
//                    $campo = ucfirst(strtr($extras->campo, "_", " "));
//                    echo "<li class='list-group-item border-0'><span class='fw-bold'>".$campo.": </span>".$extras->contenido."</li>";
//                    echo "</ul>";
//                 }
              ?>
              <!-- FIN DATOS ADICIONALES -->
<!--                <p>
                <form action="alumno_extras.php" method="POST" />
                  <input type="text" name="id" id="id" value="<?php //echo $id; ?>" hidden>                  
                  <input type="submit" name="submit" id="submit" value="Agregar o editar datos" class="btn btn-danger btn-sm" />
                </form>
                </p>

              </div>
            </div>
          </div>
          </div>
    </div> 
--><!-- FIN ACCORDION -->    
    </li>
    </ul>
</div>
    <!-- FIN CARD PROFILE -->




<div style="height: 7vh;"></div>

<div class="container col d-flex justify-content-center">
    <h1>Notas por Cuatrimestres</h1>
</div>

<div class="container col d-flex justify-content-center">
    <div id="tabuCuat"></div>
</div>

<div style="height: 7vh;"></div>

<div class="container col d-flex justify-content-center">
    <h1>Notas Finales</h1>
</div>

<div class="container d-flex justify-content-center">
    <div id="tabuFinal" style="width:60%;"></div>
</div>

<div style="height: 7vh;"></div>

<div class="container col d-flex justify-content-center">
    <h1>Pre-Inscripción de Materias</h1>
</div>

<div class="container col d-flex justify-content-center">
    <div class="alert alert-info text-center" role="alert">
        El sistema está preparado para que detecte si has aprobado las materias correlativas antes de inscribirte a una determinada asignatura. <br/>
        Pero teniendo en cuenta de que siempre hay casos particulares que requieren una atención especial, la decisión final de inscribir un alumno a una materia siempre la tomará una persona.<br/> 
        De esta forma se evitan errores que se puedan presentar en el sistema.<br/>
        Por lo tanto primero haces una pre-inscripción y esperas a que alguien la revise. <br/>
        Mientras tanto puedes consultar el estado de la inscripcion en la sección <i>"Ver el estado de las pre-inscripciones a materias".</i> <br/>
        Si la materia a la que te habías pre-inscripto ya no aparece allí, es porque ya se ha validado dicha inscripción y estás inscripto a la materia.
    </div>
</div>

    <!-- Aca el boton se activa o desactiva dependiendo del valor de onoff -->
<div class="container col d-flex justify-content-center">      
    <a href="<?php echo $btnHref; ?>" class="btn <?php echo $btnClass; ?>">Ir a la sección de pre-inscripciones</a>
</div>

<div style="height: 7vh;"></div>

<div class="container col d-flex justify-content-center">
    <h1>Ver el estado de las Pre-Inscripciones</h1>
</div>

<div class="container col d-flex justify-content-center">
    <div class="alert alert-info text-center" role="alert">
        Aquí puedes consultar el estado de las pre-inscripciones a materias.<br/>
        En la columna "Observaciones" pueden dejarte algún mensaje de interés relacionado con el estado de confirmacion de la pre-inscripción.
    </div>
</div>

<div class="container d-flex justify-content-center">
    <div id="tabuestado" style="width:60%;"></div>
</div>

                
<div style="height: 27vh;"></div>







<div style="height: 20vh;"></div>

<?php } else { ?>

    <!-- SI NO ESTAS LOGUEADO COMO ALUMNO -->
        <?php
        include_once $abs_us_root.$us_url_root.'/users/account.php';
        ?>
    
<?php } ?>


<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>

<!-- TEMA TABULATOR -->
<link href="<?=$us_url_root?>css/tabulator/celeste.css" rel="stylesheet">

<!-- --------------------------------------------------------------------------------------------------------------------------
                                                    SCRIPTS
-------------------------------------------------------------------------------------------------------------------------- -->

<script type="text/javascript">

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




var datacuat = <?php echo $jsoncuat ; ?>;
var datafinales = <?php echo $jsonfinales ; ?>;
var dataestado = <?php echo $jsonpre ; ?>;
var ida = <?php echo $getID ; ?>;


var divcuat = !!document.getElementById("tabuCuat"); //Aca compruebo si existe el div tabuMat
if (divcuat) {
//TABLA CUATRIMESTRES
var tablecuat = new Tabulator("#tabuCuat", {
    data:datacuat,
    layout:"fitDataStretch",
    pagination:"local",
    paginationSize:10,
    paginationSizeSelector:[10, 15, 20, true],
    columns:[
        {title:"Materia", field:"materia", headerFilter:true, headerFilterPlaceholder:"Buscar por materia: ", formatter:"html"},
        {title:"Carrera", field:"carrera", headerFilter:true, headerFilterPlaceholder:"Buscar por carrera: ", formatter:"html"},
        {title:"Profesor", field:"profesor", headerFilter:true, headerFilterPlaceholder:"Buscar por profesor: "},
        {title:"Fecha Cuat 1", field:"fechacuat1", headerFilter:true, headerFilterPlaceholder:"Fecha: ", formatter:nullDate},
        {title:"Cuat 1", field:"cuat1"},
        {title:"Fecha Cuat 2", field:"fechacuat2", headerFilter:true, headerFilterPlaceholder:"Fecha: ", formatter:nullDate},
        {title:"Cuat 2", field:"cuat2"},
        {title:"Fecha Recup", field:"fecharecup", headerFilter:true, headerFilterPlaceholder:"Fecha: ", formatter:nullDate},
        {title:"Recup", field:"recup"},
    ],
});

}


var divfinal = !!document.getElementById("tabuFinal"); //Aca compruebo si existe el div tabuMat
if (divfinal) {
//TABLA FINALES
var tablecuat = new Tabulator("#tabuFinal", {
    data:datafinales,
    layout:"fitColumns",
    pagination:"local",
    paginationSize:10,
    paginationSizeSelector:[10, 15, 20, true],
    columns:[
        {title:"Materia", field:"materia", headerFilter:true, headerFilterPlaceholder:"Buscar por materia: ", formatter:"html"},
        {title:"Carrera", field:"carrera", headerFilter:true, headerFilterPlaceholder:"Buscar por carrera: ", formatter:"html"},
        //{title:"Nota Escrito", field:"escrito"},
        //{title:"Nota Oral", field:"oral"},
        {title:"Nota Final", field:"final"},
    ],
});
}

var buttonform = !!document.getElementById("btnform"); //Aca compruebo si existe el div 
if (buttonform) {
document.getElementById("btnform").addEventListener("click", function(){
    document.getElementById("idalumno").value = ida;  
    document.getElementById("preform").submit();
});
}


var tabuestado = !!document.getElementById("tabuestado"); //Aca compruebo si existe el div 
if (tabuestado) {
//TABLA PREINSCRIPCION
var tablestado = new Tabulator("#tabuestado", {
    data:dataestado,
    columns:[
        {title:"Fecha de solicitud", field:"fecha", formatter:function(cell, formatterParams){
          var celda = cell.getValue();
          var data = luxon.DateTime.fromFormat(celda, "yyyy-MM-dd").toFormat("dd/MM/yyyy");                      
          return data;
        },
        },
        {title:"Materia", field:"materia", formatter:"html"},
        {title:"Carrera", field:"carrera", formatter:"html"},
        {title:"Observaciones", field:"observaciones", formatter:"html"},
    ],
});
}
</script>