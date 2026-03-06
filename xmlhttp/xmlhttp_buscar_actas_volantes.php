<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$fecha = Input::get('fecha');
$instId = getInstitucionIdForRead();
$datos = $db->query("SELECT DISTINCT aa_notas_finales.materia AS id, aa_materias.materia 
					 FROM aa_notas_finales, aa_materias
					 WHERE fecha = ? AND aa_notas_finales.materia = aa_materias.id AND aa_notas_finales.institucion_id = ? AND aa_materias.institucion_id = ?", [$fecha, $instId, $instId])->results();

//$porfecha = json_encode($datos);


?>

<aca>
<label for="porfecha">Materia</label>	
<select class="form-select" id="porfecha" name="porfecha" onchange="porfecha(this.value)">
  <option selected>Seleccione...</option>

  	<?php
  		foreach ($datos as $record) {

    	$idMateria = $record->id;
    	$materia = $record->materia;

    	 
    	echo "<option value='$record->id'> $record->materia </option>";
    
} ?>
</select>






<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>



<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->
<!--                                                        S C R I P T S                                                               -->
<!-- ---------------------------------------------------------------------------------------------------------------------------------- --> 

