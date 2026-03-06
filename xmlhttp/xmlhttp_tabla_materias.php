<?php
$template_override = 'ajax';
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$carrera = Input::get('c');
$anio = Input::get('a');
$instId = getInstitucionIdForRead();

$tabla = $db->query("SELECT aa_materias.id, aa_materias.materia, aa_condiciones.id AS condid, aa_condiciones.condicion
					 FROM aa_materias, aa_condiciones 
					 WHERE aa_materias.carrera = ? AND aa_materias.anio = ? AND aa_materias.condicion = aa_condiciones.id AND aa_materias.institucion_id = ? AND aa_condiciones.institucion_id = ?", [$carrera, $anio, $instId, $instId])->results();

$jsonTabla = json_encode($tabla);

?>
<aca>
<div id="responseTabla"><?php echo $jsonTabla; ?></div>