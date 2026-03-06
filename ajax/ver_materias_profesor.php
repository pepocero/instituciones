<?php
//Al usar este template en el data del javascript no trae todo el codigo html
//$template_override = 'ajax'; //ESTO HACE USAR OTRO TEMPLATE PARA ESTA HOJA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$instId = getInstitucionIdForRead();
$data = $db->query("SELECT DISTINCT aa_materias.id AS idMat, aa_materias.materia, aa_profesores.nombre, aa_profesores.apellido, aa_carreras.carrera
                      FROM aa_profesor_materia, aa_profesores, aa_materias, aa_carreras
                      WHERE aa_profesor_materia.materia = aa_materias.id AND aa_materias.carrera = aa_carreras.id AND aa_profesores.id = aa_profesor_materia.profesor
                      AND aa_profesor_materia.institucion_id = ? AND aa_profesores.institucion_id = ? AND aa_materias.institucion_id = ? AND aa_carreras.institucion_id = ?
                      ORDER BY aa_profesores.apellido ASC, aa_materias.materia ASC, aa_carreras.carrera ASC
                      ", [$instId, $instId, $instId, $instId])->results();

echo json_encode($data, JSON_UNESCAPED_UNICODE);

?>