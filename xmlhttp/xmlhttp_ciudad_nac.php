<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$provincia = Input::get('q');


$ciudades = $db->query("SELECT * FROM localidades WHERE id_provincia = ? ORDER BY localidad",[$provincia])->results();


?>
<aca>

	
<select id="ciudadnac" class="form-control" name="ciudadnac">
  <option selected>Seleccione una ciudad</option>

  	<?php
  		foreach ($ciudades as $record) {

    	$idCiudad = $record->id;
    	$ciudad = $record->localidad;

    	 
    	echo "<option value='$idCiudad'> $ciudad </option>";
    
} ?>
</select>