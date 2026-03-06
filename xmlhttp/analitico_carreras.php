<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}



$id = Input::get('id');



$instId = getInstitucionIdForRead();
$carreras = $db->query("SELECT DISTINCT aa_carreras.id, aa_carreras.carrera 
             FROM aa_acreditacion, aa_materias, aa_carreras
             WHERE aa_acreditacion.alumno = ? AND aa_acreditacion.materia = aa_materias.id AND aa_materias.carrera = aa_carreras.id
             AND aa_acreditacion.institucion_id = ? AND aa_materias.institucion_id = ? AND aa_carreras.institucion_id = ?
					   ", [$id, $instId, $instId, $instId])->results();


?>


<aca>
<label for="carreras">Carreras</label> 
<select class="form-select col-md-4" id="carreras" name="carreras" onchange="showMateria(this.value)">
  <option selected>Seleccione una Carrera</option>

    <?php
      foreach ($carreras as $record) {

      echo "<option value='$record->id'> $record->carrera </option>";
    
} ?>
</select>


