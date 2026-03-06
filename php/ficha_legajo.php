<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}



$tiempo = time();
$id = htmlspecialchars(Input::get('id'));
$instId = getInstitucionIdForRead();

// VOLVER
 if (empty($id)) {  
   Redirect::to('buscar_alumno.php'); 
 }

$campo = $db->query("SELECT * FROM aa_alumnos WHERE id = ? AND institucion_id = ?", [$id, $instId])->results();

foreach ($campo as $record) {       
        $getID = $record->id;
        $getNombre = $record->nombre; 
        $getApellido = $record->apellido;
        $nombreApellido = $getApellido.", ".$getNombre;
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

$campos_adicionales = $db->query("SELECT aa_campos_extras.id AS id_campo, aa_campos_extras.campo, aa_extras_alumnos.contenido
                                  FROM aa_campos_extras, aa_extras_alumnos
                                  WHERE aa_extras_alumnos.alumno = ? AND aa_campos_extras.id = aa_extras_alumnos.campo AND aa_campos_extras.institucion_id = ? AND aa_extras_alumnos.institucion_id = ?
                                  ", [$id, $instId, $instId])->results();

$datos_extras = $db->query("SELECT * FROM aa_campos_extras WHERE institucion_id = ?", [$instId])->results();

$map_extras = [];
foreach ($campos_adicionales as $ca) {
    $map_extras[$ca->id_campo] = $ca->contenido;
}

$profesores = $db->query("SELECT id, Apellido, Nombre FROM aa_profesores WHERE institucion_id = ?", [$instId])->results();
$array = array();
foreach ($profesores as $value) {
    $array[] = array(
        'value' => $value->id,
        'label' => $value->Apellido . ", " . $value->Nombre,
    );
}
$profesores = json_encode($array, JSON_UNESCAPED_UNICODE);
//echo $profesores;

$condiciones = $db->query("SELECT * FROM aa_condiciones WHERE institucion_id = ?", [$instId])->results();
$arraycond = array();
foreach ($condiciones as $value) {
    $arraycond[] = array(
        'value' => $value->id,
        'label' => $value->condicion,
    );
}
$condiciones = json_encode($arraycond, JSON_UNESCAPED_UNICODE);


require_once $abs_us_root.$us_url_root.'modales/editar_alumno.php';

?>

<!-- Agregar css de foto de perfil -->
<link rel="stylesheet" type="text/css" href="../css/profile.css?ts=<?php echo $tiempo; ?>">
<style>
  body{
    font-size: 10px;
  }
  /* Menú contextual columna Profesor - más alto y vistoso */
  .tabulator-menu {
    min-width: 220px;
    padding: 6px 0;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    border-radius: 8px;
    border: 1px solid rgba(0,0,0,0.08);
  }
  .tabulator-menu .tabulator-menu-item {
    padding: 10px 16px;
    font-size: 0.95rem;
  }
  .tabulator-menu .tabulator-menu-item.tabulator-menu-item-disabled {
    opacity: 1;
  }
  .tabulator-menu .tabulator-menu-titulo {
    display: block;
    font-weight: 600;
    font-size: 1rem;
    color: #1e3a5f;
    padding: 4px 0;
  }
  .tabulator-menu .tabulator-menu-item:not(.tabulator-menu-item-disabled):hover {
    background: #e8f0fe;
  }
  .tabulator-menu .tabulator-menu-separator {
    margin: 4px 0;
  }
  /* Evitar selección de texto en celda Ciclo al doble clic */
  .celda-ciclo-no-select {
    user-select: none;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    display: block;
  }
</style>

<!-- Agrego el Cropper (v1.6.2 - API constructor; v2 usa web components) -->
<link rel="stylesheet" href="https://unpkg.com/dropzone/dist/dropzone.css" />
<link href="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.css" rel="stylesheet"/>
<script src="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.js"></script>

<div style="height: 5rem;"></div><!-- Espacio Vertical -->

<!-- ID -->
<input type="text" name="id" id="id" value="<?php echo $id;?>" hidden>

 <!-- NUEVO CARD PROFILE ----------------------------------------------------------------------------------------------------->
 <div class="container col d-flex flex-column justify-content-center">
    <ul class="ul-cards">
    <li style="--accent-color: #68AFFF">
          <div class="icon">
            <!-- FOTO DE PERFIL -->    
            <div class="image_area">              
                    <form method="post">
                      <label for="upload_image">                      
                        <img src="<?php echo $imagen; ?>" id="uploaded_image" onerror="this.src='../images/user.png'">                       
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
                <li class="list-group-item"><strong>Ciudad de Nacimiento: </strong> <?php echo $c_nacimiento; ?></li>
                <li class="list-group-item"><strong>Ciudad de Residencia: </strong> <?php echo $c_residencia; ?></li>
                <li class="list-group-item"><strong>Código Postal: </strong> <?php echo $getCP; ?></li>
                <li class="list-group-item"><strong>Dirección de Residencia:</strong> <?php echo $getDireccion; ?></li>
                <li class="list-group-item"><strong>Teléfono:  </strong><?php echo $getTelefono; ?></li>
                <li class="list-group-item"><strong>Teléfono de Contacto:</strong> <?php echo $getTelefono_contacto; ?></li>
                <li class="list-group-item"><strong>Vínculo del Contacto: </strong> <?php echo $getVinculo; ?></li>
                <li class="list-group-item"><strong>Email:</strong> <?php echo $getEmail; ?></li>
                <li class="list-group-item"><strong>Sexo:</strong> <?php echo $getSexo == 'M' ? 'Masculino' : ($getSexo == 'F' ? 'Femenino' : 'Otro'); ?></li>
                <li class="list-group-item"><strong>Regular:</strong> <?php echo $getRegular == '1' ? 'Regular' : 'No Regular'; ?></li>
            </ul>
            <?php $extras_con_contenido = array_filter($campos_adicionales, function($e) { return trim($e->contenido ?? '') !== ''; }); if (!empty($extras_con_contenido)): ?>
            <div class="mt-3"></div>
            <ul class="list-group list-group-horizontal col d-flex flex-row">
                <?php foreach ($extras_con_contenido as $extras): ?>
                <li class="list-group-item"><strong><?php echo htmlspecialchars(ucfirst(strtr($extras->campo, "_", " "))); ?>:</strong> <?php echo htmlspecialchars($extras->contenido); ?></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
            <div class="container d-flex flex-column justify-content-center" style="width: 30%;">
            <a data-toggle="modal" href="#myModal" class="btn buton_edit">Editar</a>
            </div>
            
          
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
                  <input type="text" name="id" id="id" value="<?php echo $id; ?>" hidden>                  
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




<!-- MODAL PARA CAMBIAR FOTO DE PERFIL -->
<div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
			  	<div class="modal-dialog modal-lg" role="document">
			    	<div class="modal-content">
			      		<div class="modal-header">
			        		<h5 class="modal-title">Recortar imagen antes de subirla</h5>
			        		<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
			          			<span aria-hidden="true">×</span>
			        		</button>
			      		</div>
			      		<div class="modal-body">
			        		<div class="img-container">
			            		<div class="row">
			                		<div class="col-md-8">
			                    		<img src="" id="sample_image" />
			                		</div>
			                		<div class="col-md-4">
			                    		<div class="preview"></div>
			                		</div>
			            		</div>
			        		</div>
			      		</div>
			      		<div class="modal-footer">
			      			<button type="button" id="crop" class="btn btn-primary">Crop</button>
			        		<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
			      		</div>
			    	</div>
			  	</div>
			</div>	
<!-- FIN MODAL PARA CAMBIAR FOTO DE PERFIL -->

<div style="height: 7rem;"></div><!-- Espacio Vertical -->
<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->
<!--                                                     FICHA    LEGAJO                                                                -->
<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->  
<!-- 
<div class="container col d-flex justify-content-center">
  <p class="titulo2"> FICHA LEGAJO </p>  
</div>
-->
<!-- boostrap alert-->
<div class="container col d-flex justify-content-center">
  <div class="alert alert-warning alert-dismissible fade show" role="alert" id="myAlert">
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    <ul>
        <li>Los <strong>datos</strong> se cambian al darle a la tecla ENTER.</li> 
        <li>Las <strong>fechas</strong> se cambian al darle al ENTER también.</li>
        <li>El <strong>Ciclo</strong> se edita con doble clic o clic derecho → Editar ciclo.</li>
        <li>Los datos de profesores y condiciones se guardan al seleccionar el nuevo valor del desplegable.</li>
        <li>Al editar una celda, ésta se pone de color roja</li>
        <li>El separador decimal es el PUNTO (7<strong>.</strong>5)</li>
        <li>Al hacer <strong>clic derecho</strong> sobre un profesor en la columna Profesor, se puede ir al legajo de ese profesor.</li>
        <strong>SI UNA CELDA NO SE PONE EN ROJO, ES QUE NO SE HA EDITADO</strong>
    </ul>
       
  </div>
</div>

<div class="container col d-flex justify-content-center">
  <div class="alert alert-primary alert-dismissible fade show" role="alert" id="myAlert2">
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    En la tabla "Cuatrimestres" la columna "Condición" se refiere a la nota con la que se aprueba cada cuatrimestre. Esta nota se establece en <strong> Materias >> Establecer notas</strong>
    <p>Si, por ejemplo, se establece que la nota para la condicion "regular" es 4, esto le dirá al sistema de correlativas que deberá aprobar cada cuatrimestre con un 4 para poder tener aprobada la cursada.</p>
       
  </div>
</div>


<div class="container col d-flex justify-content-center">
  <p class="titulo3">CALIFICACION DE CURSADA</p>
</div>

<!-- FILTRO SELECTOR CARRERA 
<div class="col d-flex align-items-start" style="background-color:#DCDCDC;padding-top:0.5em;padding-bottom: 0.5em;">
  <select class="form-control col-2" id="miSelector">
    <option disabled selected>Filtar por Carrera...</option>
  </select> 
  <button class=" btn btn-primary" id="limpiarFiltro">Limpiar Filtro</button>
</div>
-->
<div class="ficha-legajo-tabla-wrap">
    <div id="tabla_cuatrimestres"></div>
</div>

<div style="height: 7rem;"></div><!-- Espacio Vertical -->

<div class="container col d-flex justify-content-center">
  <p class="titulo3">ACREDITACION</p>
</div>

<div class="ficha-legajo-tabla-wrap">
    <div id="tabla_acreditacion"></div>
</div>


<div style="height: 7rem;"></div><!-- Espacio Vertical -->
<!--
<div class="container col d-flex justify-content-center">
  <p class="titulo3">EQUIVALENCIAS</p>
</div>

<div class="container col d-flex justify-content-center">
    <div id="tabla_equivalencias"></div>
</div>
-->
<div style="height: 10vh;"></div><!-- Espacio Vertical -->
<hr/>
<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->
<!--                                                     INSCRIPCION A MATERIAS                                                         -->
<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->  

<div class="container col d-flex justify-content-center">
  <p class="titulo2">INSCRIPCION A MATERIAS - VER PREINSCRIPCIONES</p>
</div>

<div class="container col-md-6 d-flex justify-content-center">
  <div class="alert alert-primary" role="alert">
    <p>En esta sección se puede inscribir al alumno en las materias que se desee. </p>
    <p>Asimismo también se pueden ver las pre inscripciones que ha solicitado el alumno desde su espacio web.</p>
  </div>
</div>

<div class="container col d-flex justify-content-center">

  <form id="inscribir" method="POST" action="../php/inscripcion_materias.php">
    <input type="text" name="alumno" id="alumno" value="<?php echo $id;?>" hidden/>
    <button type="submit" class="btn btn-primary">Ir a la página de inscripcion</button>
  </form> 
</div>
<div style="height: 10vh;"></div><!-- Espacio Vertical -->

<hr/>

<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->
<!--                                                     MATERIAS PARA EXAMEN FINAL                                                     -->
<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->
<div class="container col d-flex justify-content-center">
  <p class="titulo2"> Materias para examen final </p>
</div>

<div class="ficha-legajo-tabla-wrap">
    <div id="tabulatorFinales"></div>
</div>

<div style="height: 15rem;"></div>

<hr/>
<!-- ------------------------------------------------------------------------------------------------------------------------------------------
                                                      ELIMINAR MATERIAS
------------------------------------------------------------------------------------------------------------------------------------------ -->

<div class="container col d-flex justify-content-center">
  <p class="titulo2">ELIMINAR MATERIAS A LAS QUE ESTA INSCRIPTO </p>
</div>

<div class="container col d-flex justify-content-center">
  <div class="alert alert-danger" role="alert">
  <i class="fa-solid fa-circle-exclamation" style="font-size: 3rem;"></i>
    &nbsp; &nbsp; Esta operación es irreversible, así que presta atención para no borrar información importante
  </div>
</div>


<div class="ficha-legajo-tabla-wrap">
  <div id="tabuDeleteMat"></div>
</div>


<div style="height: 15rem;"></div>
<!-- ------------------------------------------------------------------------------------------------------------------------------------------
                                               CERTIFICADO DE ALUMNO REGULAR
------------------------------------------------------------------------------------------------------------------------------------------ -->
<hr/>
<div class="container col d-flex justify-content-center">
  <p class="titulo2">IMPRIMIR CERTIFICADO DE ALUMNO REGULAR </p>
</div>
<div style="height: 10rem;"></div>
<div class="container col d-flex justify-content-center">
  <form method="POST" action="../xmlhttp/xmlhttp_certificados_regular.php">
    <input type="text" name="idAlumno" id="idAlumno" value="<?php echo $id;?>" hidden/>
    <button type="submit" class="btn btn-primary">Imprimir Certificado Alumno Regular</button>
  </form>
</div>

<div style="height: 15rem;"></div>
<hr/>



<!-- ------------------------------------------------------------------------------------------------------------------------------------------
                                               CERTIFICADO ANALITICO
------------------------------------------------------------------------------------------------------------------------------------------ -->

<div class="container col d-flex justify-content-center">
  <p class="titulo2">IMPRIMIR CERTIFICADO ANALITICO </p>
</div>
<div style="height: 10rem;"></div>

<?php
    $carreras = $db->query("SELECT DISTINCT aa_carreras.id, aa_carreras.carrera 
    FROM aa_acreditacion, aa_materias, aa_carreras
    WHERE aa_acreditacion.alumno = ? AND aa_acreditacion.materia = aa_materias.id AND aa_materias.carrera = aa_carreras.id
    AND aa_acreditacion.institucion_id = ? AND aa_materias.institucion_id = ? AND aa_carreras.institucion_id = ?
    ", [$id, $instId, $instId, $instId])->results();
?>
<div class="container col d-flex justify-content-center">
<p style="font-family: 'Anton', sans-serif; font-size: 1.5vw;">Carreras</p> 
</div>


<div class="container col d-flex justify-content-center">
    
    <select class="form-select col-md-3" id="carreras" name="carreras" onchange="showMateria(this.value)">
      <option selected>Seleccione una Carrera</option>

        <?php
          foreach ($carreras as $record) {

          echo "<option value='$record->id'> $record->carrera </option>";
        
    } ?>
    </select>
</div>

<form id="enviar" method="POST" action="../xmlhttp/xmlhttp_certificados_analitico.php">
	<input type="text" name="id" id="id" value="<?php echo $id;?>" hidden>
	<input type="text" name="carrera" id="carrera" hidden>
</form>

<div style="height: 10rem;"></div>

<hr/>

<div style="height: 10rem;"></div>
<!-- ------------------------------------------------------------------------------------------------------------------------------------------
                                                      ELIMINAR ALUMNO
------------------------------------------------------------------------------------------------------------------------------------------ -->


<div class="container col d-flex justify-content-center">
  <p class="titulo2" style="color: red;">ELIMINAR ALUMNO</p>
</div>

<div style="height: 30vh;"></div><!-- Espacio Vertical -->

<div class="container d-flex justify-content-center">
  <button id="btnDelete" name="btnDelete" class="btn btn-danger btn-sm"> ELIMINAR ALUMNO</button>
</div>


<div style="height: 35rem;"></div>

<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>

<!-- <link href="../css/tabulator/legajo.css" rel="stylesheet"> Este esta bien, es el celeste pero con menos espaciado -->
<link href="../css/tabulator/tabulator.css" rel="stylesheet">
<link href="../css/ficha_legajo_tablas.css?ts=<?php echo $tiempo; ?>" rel="stylesheet">

<script type="text/javascript">     
    const profesores = <?php echo $profesores; ?>;    
    let condiciones = <?php echo $condiciones; ?>;
    let id_alumno = <?php echo $id; ?>;
</script>

<script type="text/javascript" src="../js/tables/ficha_legajo.js?ts=<?php echo $tiempo; ?>"></script>
<script type="text/javascript" src="../js/pages/ficha_legajo.js?ts=<?php echo $tiempo; ?>"></script>
<script type="text/javascript" src="../js/photo.js?ts=<?php echo $tiempo; ?>"></script>
