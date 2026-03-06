<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$fecha = Input::get('fecha');
$instId = getInstitucionIdForRead();
$actas = $db->query("SELECT DISTINCT aa_materias.id, aa_materias.materia
FROM aa_notas_finales, aa_materias 
WHERE aa_notas_finales.fecha = ? AND aa_notas_finales.materia = aa_materias.id AND aa_notas_finales.institucion_id = ? AND aa_materias.institucion_id = ?
					 ", [$fecha, $instId, $instId])->results();

$data = json_encode($actas);
//echo "$data";
?>
<aca>
<div id="responseMaterias"><?php echo $data; ?></div>






<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>