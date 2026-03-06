<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


// $query = $db->query("SELECT aa_alumnos.id, aa_alumnos.nombre, aa_alumnos.apellido, aa_alumnos.dni, aa_materias.materia, aa_carreras.carrera, aa_acreditacion.final 
// 					FROM aa_acreditacion, aa_carreras, aa_materias, aa_alumnos
// 					WHERE aa_acreditacion.alumno = aa_alumnos.id AND aa_acreditacion.materia = aa_materias.id AND aa_materias.carrera = aa_carreras.id AND aa_acreditacion.final >= 4")->results();

//$id = 46; //En teoria este id es el id del alumno en de la ficha del alumno
$dni = $user->data()->username;
$instId = getInstitucionIdForRead();
$id = $db->query("SELECT id FROM aa_alumnos WHERE dni = ? AND institucion_id = ?", [$dni, $instId])->first()->id;
//echo $id;


$nombreApellido = $db->query("SELECT CONCAT(nombre, ' ', apellido) AS nombre FROM aa_alumnos WHERE id = ? AND institucion_id = ?", [$id, $instId])->first()->nombre;
//echo $nombreApellido;




?>

<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->
<!--                                                     INSCRIPCION A MATERIAS                                                         -->
<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->  

<a href="index.php" class="btn btn-warning fw-bold">Volver a mi  Area Personal</a>

<div style="height: 7vh;"></div><!-- Espacio Vertical -->

<div class="container col d-flex justify-content-center">
  <p style="font-family: 'Anton', sans-serif; font-size: 1.8vw;"> Inscripcion a Materias para: &nbsp;</p>
  <p style="font-family: 'Anton', sans-serif; font-size: 1.8vw;" class="text-muted"> <?php  echo $nombreApellido; ?> </p>
</div>

<div class="container w-100 d-flex flex-column align-items-center">
  <div class="row justify-content-center w-100"><!-- Div ROW FECHAS -->
    <div class="form-group col-md-2" id="fecha_inscripcion">
      <label for="fechaInscripcion">Fecha Inscripción</label>
      <input type="text" class="form-control" id="fechaInscripcion" readonly>
    </div>

    <div class="form-group col-md-3" id="carrera">    
      <label for="selectCarrera">Carrera</label>
      <select class="form-select" id="selectCarrera" name="selectCarrera">
        <option value="0" selected>Seleccionar una carrera</option>
        <?php
          $listCarreras = $db->query("SELECT * FROM aa_carreras WHERE institucion_id = ?", [$instId])->results();
          foreach ($listCarreras as $carrera) {
            echo "<option value='{$carrera->id}'>{$carrera->carrera}</option>";
          }
        ?>
      </select>
    </div>
      
    <div class="form-group col-md-2">
      <div id="llenarAnios"></div>
    </div>      
  </div><!-- Fin Div ROW FECHAS -->

  <div class="form-group col-md-6" id="tabulator">
    <div class="alert alert-warning" role="alert">
      De la siguiente lista de materias, selecciona en la que quieras inscribirte
    </div>
    <div id="tabuMat"></div>
  </div>

  <div class="form-group col-md-3">
    <div id="llenarMaterias"></div>
  </div>

  <button id="botonInscribir" class="btn btn-danger mt-3">INSCRIBIRSE A LA MATERIA SELECCIONADA</button>
</div>


<form id="enviar" method="POST" action="xmlhttp_preinscripcion.php" hidden>
<input type="text" name="sendFecha" id="sendFecha" value="0">
<input type="text" name="sendCarrera" id="sendCarrera" value="0">
<input type="text" name="sendAlumno" id="sendAlumno" value="0">
<input type="text" name="sendMateria" id="sendMateria" value="0">
</form>    


<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>

<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->
<!--                                                        S C R I P T S                                                               -->
<!-- ---------------------------------------------------------------------------------------------------------------------------------- --> 


<script src="<?=$us_url_root?>js/papaparse.min.js"></script> 




<script type="text/javascript">

    // AL CARGAR LA PAGINA ESTO OCULTA EL BOTON ENVIAR DEL FORMULARIO  -----------------------------------------------------------------
    $( document ).ready(function() {      
        $('#fecha_inscripcion').hide();
        $('#boton').hide();
        $('#botonInscribir').hide();
        $('#tabulator').hide();
        $('#subir').hide();
        var send_fecha = luxon.DateTime.now().toFormat('yyyy-MM-dd');  
        var show_fecha = luxon.DateTime.now().toFormat('dd/MM/yyyy'); 
        $('#fechaInscripcion').val(show_fecha);
        $('#sendFecha').val(send_fecha);

});

// AL SELECCIONAR UNA FECHA SE MUESTRA EL DIV DE CARRERA ------------------------------------------------------------------------
$("#fechaInscripcion").on("change", function(e) {
    e.preventDefault();
    
    $('#carrera').show();
  
  });

// 1º  -   CARRERA  ---------------------------------------------------------------------------------------------------------------

$("#selectCarrera").change(function(){

var selectCarrera = $("#selectCarrera").val();
$("#sendCarrera").val(selectCarrera);

var xmlhttp = new XMLHttpRequest();
xmlhttp.onreadystatechange = function() {
  if (this.readyState == 4 && this.status == 200) {
  
  const sample = this.responseText; //ACA GUARDO LA RESPUESTA EN LA VARIABLE SAMPLE  
  var substr = sample.substring(sample.indexOf('<aca>'));//ESTO ELIMINA TODO EL TEXTO ANTERIOR AL TAG aca
  document.getElementById("llenarAnios").innerHTML = substr; //ESTO IMPRIME EL RESULTADO EN HTML  

}
};
xmlhttp.open("GET","../xmlhttp/xmlhttp_anio.php?q="+selectCarrera,true);
xmlhttp.send();

});



// 2º - AÑOS --------------------------------------------------------------------------------------------------------------

function showAnio(str) {
      
      var selectAnio = $("#materiasAnios").val();
      var selectCarrera = $("#selectCarrera").val();
      var id = <?php echo $id; ?>; 
      $("#sendAlumno").val(id);
     
      var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
        
        const sample = this.responseText; //ACA GUARDO LA RESPUESTA EN LA VARIABLE SAMPLE  
        var substr = sample.substring(sample.indexOf('<aca>'));//ESTO ELIMINA TODO EL TEXTO ANTERIOR AL TAG aca
        document.getElementById("llenarMaterias").innerHTML = substr; //ESTO IMPRIME EL RESULTADO EN HTML
        
        $("#llenarMaterias").hide();
        $('#tabulator').show();
        
  
        var datos = document.getElementById("response").innerHTML;
        tablemat.setData(datos);
  
  
  
      }
    };
    xmlhttp.open("GET","../xmlhttp/xmlhttp_inscripcion_materia.php?anio="+selectAnio+"&carrera="+selectCarrera,true);
    xmlhttp.send();
  
    };


//define table
var tablemat = new Tabulator("#tabuMat", {
    layout:"fitDataStretch",
    autoColumns:true,
    selectableRows:true,
    selectableRowsRangeMode:"click",
    
});



tablemat.on("rowClick", function(e, row){
    //e - the click event object
    //row - row component
    var materia = row.getData().id;
    //alert(materia);
    document.getElementById("sendMateria").value = materia;
    $('#botonInscribir').show();
});


document.getElementById("botonInscribir").addEventListener("click", function(){
  document.getElementById("enviar").submit();

});


</script>