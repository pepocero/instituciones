<?php
//Al usar este template en el data del javascript no trae todo el codigo html
//$template_override = 'ajax'; //ESTO HACE USAR OTRO TEMPLATE PARA ESTA HOJA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$id = Input::get('id');

/* ESTABA ESTO Y LO SAQUE PARA SOLUCIONAR EL TEMA DE LOS PROFESORES
$matprof = $db->query("SELECT aa_materias.id AS idMat, aa_materias.materia, aa_profesor_materia.id, aa_carreras.carrera
                       FROM aa_profesor_materia, aa_materias, aa_carreras
                       WHERE aa_profesor_materia.profesor = ? AND aa_profesor_materia.materia = aa_materias.id AND aa_materias.carrera = aa_carreras.id
                       ORDER BY aa_materias.orden ASC", [$id])->results();

$jsonmatprof = json_encode($matprof);
echo $jsonmatprof;
*/

$instId = getInstitucionIdForRead();
$matprof = $db->query("SELECT DISTINCT aa_cuatrimestres.materia AS idMat, aa_materias.materia, aa_carreras.carrera
FROM aa_cuatrimestres, aa_materias, aa_carreras
WHERE aa_cuatrimestres.docente = ? AND aa_cuatrimestres.materia = aa_materias.id AND aa_cuatrimestres.carrera = aa_carreras.id
AND aa_cuatrimestres.institucion_id = ? AND aa_materias.institucion_id = ? AND aa_carreras.institucion_id = ?
ORDER BY aa_carreras.id ASC, aa_materias.orden ASC", [$id, $instId, $instId, $instId])->results();

$jsonmatprof = json_encode($matprof);
echo $jsonmatprof;




?>