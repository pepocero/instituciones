<?php
//Al usar este template en el data del javascript no trae todo el codigo html
//$template_override = 'ajax'; //ESTO HACE USAR OTRO TEMPLATE PARA ESTA HOJA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}



$instId = getInstitucionIdForRead();
$query = $db->query("SELECT DISTINCT aa_alumnos.id, aa_alumnos.nombre, aa_alumnos.apellido, aa_alumnos.dni
					FROM aa_acreditacion, aa_alumnos
					WHERE aa_acreditacion.alumno = aa_alumnos.id AND aa_acreditacion.final >= 4 AND aa_acreditacion.institucion_id = ? AND aa_alumnos.institucion_id = ?", [$instId, $instId])->results();


echo json_encode($query, JSON_UNESCAPED_UNICODE);
?>