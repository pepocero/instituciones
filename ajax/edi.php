<?php
//Al usar este template en el data del javascript no trae todo el codigo html
//$template_override = 'ajax'; //ESTO HACE USAR OTRO TEMPLATE PARA ESTA HOJA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$instId = getInstitucionIdForRead();
$campo = $db->query("SELECT aa_materias.id, aa_materias.materia, aa_materias.carrera, aa_carreras.carrera, aa_materias.anio  
					 FROM aa_materias, aa_carreras
					 WHERE aa_materias.id IN (4,9,20,47,58,65,74) AND aa_materias.carrera = aa_carreras.id AND aa_materias.institucion_id = ? AND aa_carreras.institucion_id = ?
					 ORDER BY aa_materias.carrera, aa_materias.anio ASC", [$instId, $instId])->results();

//$campo = $db->query("SELECT id FROM aa_materias WHERE materia = 'EDI'")->results();


echo json_encode($campo, JSON_UNESCAPED_UNICODE);

?>