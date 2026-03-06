<?php
//Al usar este template en el data del javascript no trae todo el codigo html
//$template_override = 'ajax'; //ESTO HACE USAR OTRO TEMPLATE PARA ESTA HOJA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$instId = getInstitucionIdForRead();
$data = $db->query("SELECT aa_materias.id, aa_materias.materia, aa_carreras.carrera, aa_materias.anio, aa_condiciones.condicion 
					FROM aa_materias, aa_carreras, aa_condiciones 
					WHERE aa_materias.carrera = aa_carreras.id AND aa_materias.condicion = aa_condiciones.id
					AND aa_materias.institucion_id = ? AND aa_carreras.institucion_id = ? AND aa_condiciones.institucion_id = ?
					", [$instId, $instId, $instId])->results();

echo json_encode($data, JSON_UNESCAPED_UNICODE);

?>