<?php
$template_override = 'ajax';
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$anio = Input::get('anio');
$carrera = Input::get('carrera');

$materias = $db->query("SELECT * FROM aa_materias WHERE carrera = '$carrera' && anio = '$anio' ORDER BY materia ASC")->results();


?>
<aca>
<label for="materias" class="form-label">Materia</label>
<select class="form-select" id="materias" name="materias" onchange="showMateria(this.value)">
  <option selected>Seleccione una materia</option>

  	<?php
  		foreach ($materias as $record) {

    	$idMateria = $record->id;
    	$materia = $record->materia;

    	 
    	echo "<option value='$record->id'> $record->materia </option>";
    
} ?>
</select>