<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$id = (int) Input::get('q');
$instId = getInstitucionIdForRead();
$materiasFinal = $db->query("SELECT aa_alumnos.id AS idAl, aa_alumnos.nombre, aa_alumnos.apellido, aa_alumnos.dni, aa_materias.materia, aa_materias.condicion, aa_cuatrimestres.cuat1, aa_cuatrimestres.cuat2, aa_cuatrimestres.recup, aa_condiciones.condicion AS condi, aa_condiciones.nota
                             FROM aa_materias, aa_cuatrimestres, aa_condiciones, aa_alumnos
                             WHERE aa_cuatrimestres.alumno = aa_alumnos.id AND aa_materias.id = aa_cuatrimestres.materia AND aa_cuatrimestres.materia = ? AND aa_materias.condicion = aa_condiciones.id
                             AND aa_materias.institucion_id = ? AND aa_cuatrimestres.institucion_id = ? AND aa_alumnos.institucion_id = ? AND aa_condiciones.institucion_id = ?
                             ", [$id, $instId, $instId, $instId, $instId])->results();




$jsonFinales = json_encode($materiasFinal);


?>



<aca>
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>	

<div id="response"><?php echo $jsonFinales; ?></div>









	