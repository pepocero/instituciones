<?php
$template_override = 'ajax';
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$anio = Input::get('anio');
$carrera = Input::get('carrera');
$instId = getInstitucionIdForRead();

$tabla = $db->query("SELECT aa_materias.id, aa_materias.materia
           FROM aa_materias 
           WHERE aa_materias.carrera = ? AND aa_materias.anio = ? AND aa_materias.institucion_id = ?
           ORDER BY orden ASC", [$carrera, $anio, $instId])->results();

$materias = json_encode($tabla);

?>



<aca>
<div id="response"><?php echo $materias; ?></div>

