<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$fecha = Input::get('fecha');
$materia = (int) Input::get('materia');
$instId = getInstitucionIdForRead();
$actas = $db->query("SELECT aa_notas_finales.id, aa_notas_finales.fecha, aa_notas_finales.escrito, aa_notas_finales.oral, aa_notas_finales.final, aa_notas_finales.libro, aa_notas_finales.folio, aa_alumnos.nombre, aa_alumnos.apellido, aa_materias.materia, aa_carreras.carrera
FROM aa_notas_finales, aa_materias, aa_carreras, aa_alumnos 
WHERE aa_notas_finales.fecha = ? AND aa_notas_finales.materia = ? AND aa_notas_finales.materia = aa_materias.id AND aa_materias.carrera = aa_carreras.id AND aa_notas_finales.alumno = aa_alumnos.id
AND aa_notas_finales.institucion_id = ? AND aa_materias.institucion_id = ? AND aa_carreras.institucion_id = ? AND aa_alumnos.institucion_id = ?
					 ", [$fecha, $materia, $instId, $instId, $instId, $instId])->results();

$data = json_encode($actas);
//echo "$data";
?>
<aca>
<div id="response"><?php echo $data; ?></div>






<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>