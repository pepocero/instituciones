<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$id = Input::get('id');
if (!$id && Input::get('sendProfesor')) {
    $id = Input::get('sendProfesor');
}
$instId = getInstitucionId();
$instIdRead = getInstitucionIdForRead();

// Procesar asignación de materias (misma lógica que asignar_profesor_materia.php)
$sendMateria = isset($_POST['sendMateria']) ? $_POST['sendMateria'] : '';
$sendProfesor = isset($_POST['sendProfesor']) ? (int) $_POST['sendProfesor'] : 0;
$sendFechaAsignacion = isset($_POST['sendFechaAsignacion']) ? trim($_POST['sendFechaAsignacion']) : '';
if (Input::exists() && $sendMateria !== '' && $sendMateria !== '[]' && $sendProfesor > 0 && $sendFechaAsignacion !== '') {
    $fechaAsignacion = null;
    if (preg_match('/^(\d{4})-(\d{2})$/', $sendFechaAsignacion, $m)) {
        $fechaAsignacion = $m[1] . '-' . $m[2] . '-01';
    }
    if ($fechaAsignacion && $instId !== 0) {
        $json = html_entity_decode($sendMateria, ENT_QUOTES, 'UTF-8');
        $array_materias = json_decode($json);

        if ($array_materias && is_array($array_materias)) {
            foreach ($array_materias as $materia) {
                $idMateria = (int) (is_object($materia) ? $materia->id : $materia['id']);
                if ($idMateria <= 0) continue;
                $fields = array(
                    'materia' => $idMateria,
                    'profesor' => $sendProfesor,
                    'fecha_asignacion' => $fechaAsignacion,
                    'institucion_id' => $instId,
                );
                $db->insert('aa_profesor_materia', $fields);
            }
        }
    }
    header("Location: ficha_profesor.php?id=" . $id);
    exit();
}

$datos = $db->query("SELECT * FROM aa_profesores WHERE id = ? AND institucion_id = ?", [$id, $instIdRead])->results();
if (empty($id) || empty($datos)) {
    Redirect::to('buscar_profesor.php');
}

$getFecha = '';
$getID = $getNombre = $getApellido = $nombreApellido = $getDni = $getCuil = '';
$getTelefono = $getCelular = $getDireccion = $getC_nacimiento = $getCP = $getC_residencia = $getEmail = $getSexo = $imagen = '';
foreach ($datos as $record) {
        $getID = $record->id;
        $getNombre = $record->nombre;
        $getApellido = $record->apellido;
        $nombreApellido = $getApellido.", ".$getNombre;
        $getDni = $record->dni;
        $getCuil = $record->cuil;
        $getFecha = $record->fecha_nac ?? '';
        $getTelefono = $record->telefono;
        $getCelular = $record->celular;
        $getDireccion = $record->direccion;
        $getC_nacimiento = $record->c_nacimiento;
        $getCP = $record->cp;
        $getC_residencia = $record->c_residencia;
        $getEmail = $record->email;
        $getSexo = $record->sexo;
        $imagen = $record->imagen;
}

$format = str_replace('/', '-', $getFecha);
$fecha = !empty($getFecha) ? date("d-m-Y", strtotime($format)) : '';


?>

<!-- Agregar css de foto de perfil -->
<link rel="stylesheet" type="text/css" href="../css/profile.css">
<link rel="stylesheet" type="text/css" href="../css/ficha_profesor.css">

<!-- Agrego el Cropper (v1.6.2 - API constructor; v2 usa web components) -->
<link rel="stylesheet" href="https://unpkg.com/dropzone/dist/dropzone.css" />
<link href="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.css" rel="stylesheet"/>
<script src="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.js"></script>

<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->
<!--                                                        DATOS DE PROFESOR                                                           -->
<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->

<div class="ficha-profesor-page">
<div class="container col d-flex justify-content-center">
  <p class="legajo-titulo">Legajo Profesor</p>
</div>



<!-- ID profesor (para photo_prof.js) -->
<input type="hidden" name="id" id="id_prof" value="<?php echo $id; ?>">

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

<div style="height: 7vh;"></div><!-- Espacio Vertical -->

<!--require php modal -->
<?php require_once '../modales/modal_cambiar_foto.php'; ?>



<div class="container section-card">
  <div class="section-header materias">MATERIAS DEL PROFESOR</div>
  <div class="section-body">
    <div id='tabuProfeMat' style="background-color: transparent;"></div>
  </div>
</div>

<div class="py-spacer"></div>

<div class="container section-card">
  <div class="section-header alumnos">ALUMNOS DE LA MATERIA SELECCIONADA</div>
  <div class="section-body">
    <div id='table-alumnos' style="background-color: transparent;"></div>
  </div>
</div>

<div class="py-spacer"></div>

<div class="container section-card">
  <div class="section-header cuatrimestres">FICHA LEGAJO DEL ALUMNO SELECCIONADO</div>
  <div class="section-body">
    <div id='tabla_cuatrimestres' style="background-color: transparent;"></div>
  </div>
</div>

<div class="py-spacer"></div>

<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->
<!--                                                ASIGNAR MATERIAS A ESTE PROFESOR                                                      -->
<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->
<div class="container asignar-materias-card">
  <div class="section-header asignar mb-3">ASIGNAR MATERIAS A ESTE PROFESOR</div>
  <div class="row row-cols-2">
    <div class="form-group col-md-3" id="carreraAsignar">
      <label for="selectCarreraAsignar">Carrera</label>
      <select class="form-select" id="selectCarreraAsignar" name="selectCarreraAsignar">
        <option value="0" selected>Seleccionar una carrera</option>
        <?php
        $listCarreras = $db->query("SELECT * FROM aa_carreras")->results();
        foreach ($listCarreras as $carrera) {
          echo "<option value='".$carrera->id."'>".$carrera->carrera."</option>";
        }
        ?>
      </select>
    </div>
    <div class="form-group col-md-2">
      <div id="llenarAniosAsignar"></div>
    </div>
  </div>

  <div class="row mt-3">
    <div class="form-group col-md-6">
      <div id="tabuMatAsignar"></div>
    </div>
    <div class="form-group col-md-3">
      <div id="llenarMateriasAsignar"></div>
    </div>
  </div>

  <div class="row mt-2" id="rowFechaAsignarFicha" style="display:none;">
    <div class="form-group col-md-3">
      <label for="fechaAsignacionFicha" class="form-label">Fecha de asignación (mes/año)</label>
      <input type="month" class="form-control" id="fechaAsignacionFicha" name="fechaAsignacionFicha" required>
    </div>
  </div>

  <button id="botonEnviarAsignar" class="btn btn-danger ms-3 mt-2">ASIGNAR MATERIAS SELECCIONADAS</button>

  <form id="enviarAsignar" method="POST" action="ficha_profesor.php?id=<?php echo $id; ?>" hidden>
    <input type="text" name="sendMateria" id="sendMateriaAsignar" value="">
    <input type="hidden" name="sendProfesor" id="sendProfesorAsignar" value="<?php echo $id; ?>">
    <input type="hidden" name="sendFechaAsignacion" id="sendFechaAsignacionFicha" value="">
  </form>
</div>

<div class="py-spacer"></div>






<div style="height: 35rem;"></div><!-- Espacio Vertical -->
</div><!-- /.ficha-profesor-page -->
<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->

<script> 
const id = <?php echo $id; ?>; 
const idProf = <?php echo $id; ?>; 

//FORMULARIO DE EDICION:
let content = '<form id="form_prof">';
content += '<input type="hidden" id="id" name="id" value="<?php echo $id; ?>">'; 
content += '<div class="input-group"> <span class="input-group-text col-md-3">Apellido</span> <input type="text" id="apellido" class="form-control" name="apellido" placeholder="Apellido" value="<?php echo $getApellido; ?>"> </div>';
content += '<div class="input-group"><span class="input-group-text col-md-3">Nombre</span><input type="text" id="nombre" class="form-control" name="nombre" value="<?php echo $getNombre; ?>"></div>';
content += '<div class="input-group"><span class="input-group-text col-md-3">DNI</span><input type="number" id="dni" class="form-control" name="dni" value="<?php echo $getDni; ?>" onkeydown="noPuntoComa(event)"></div>';
content += '<div class="input-group"><span class="input-group-text col-md-3">CUIL</span><input type="number" id="cuil" class="form-control" name="cuil" value="<?php echo $getCuil; ?>" onkeydown="noPuntoComa(event)"></div>';
content += '<div class="input-group"><span class="input-group-text col-md-3">Nacimiento</span><input type="date" id="fecha_nac" class="form-control" name="fecha_nac" value="<?php echo $getFecha; ?>"></div>';
content += '<div class="input-group"><span class="input-group-text col-md-3">Ciudad de Nacimiento</span><input type="text" id="c_nacimiento" class="form-control" name="c_nacimiento" value="<?php echo $getC_nacimiento; ?>"></div>';
content += '<div class="input-group"><span class="input-group-text col-md-3">Telefono</span><input type="text" id="telefono" class="form-control" name="telefono" value="<?php echo $getTelefono; ?>"></div>';
content += '<div class="input-group"><span class="input-group-text col-md-3">Celular</span><input type="text" id="celular" class="form-control" name="celular" value="<?php echo $getCelular; ?>"></div>';
content += '<div class="input-group"><span class="input-group-text col-md-3">Direccion</span><input type="text" id="direccion" class="form-control" name="direccion" value="<?php echo $getDireccion; ?>"></div>';
content += '<div class="input-group"><span class="input-group-text col-md-3">Ciudad de Residencia</span><input type="text" id="c_residencia" class="form-control" name="c_residencia" value="<?php echo $getC_residencia; ?>"></div>';
content += '<div class="input-group"><span class="input-group-text col-md-3">C.P</span><input type="text" id="cp" class="form-control" name="cp" value="<?php echo $getCP; ?>"></div>';
content += '<div class="input-group"><span class="input-group-text col-md-3">E-mail</span><input type="text" id="email" class="form-control" name="email" value="<?php echo $getEmail; ?>"></div>';
content += '<div class="input-group"><span class="input-group-text col-md-3">Sexo</span><select id="sexo" class="form-control" name="sexo"><option value="<?php echo $getSexo; ?>"selected><?php echo $getSexo; ?></option><option value="F">Femenino</option><option value="M">Masculino</option></select></div>';
content += '<div class="form-check"><input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" required><label class="form-check-label" for="flexCheckDefault">Todos los datos son correctos!</label></div>';
content += '';
content += '';

</script>
<script src="<?=$us_url_root?>js/pages/ficha_profesor.js"></script>
<script src="<?=$us_url_root?>js/pages/asignar_profesor_ficha.js"></script>
<script src="<?=$us_url_root?>js/photo_prof.js"></script>
<script src="<?=$us_url_root?>js/validacionalta.js"></script> 
