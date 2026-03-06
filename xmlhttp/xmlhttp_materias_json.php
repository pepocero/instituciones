<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$anio = Input::get('anio');
$carrera = Input::get('carrera');
$instId = getInstitucionIdForRead();

$materias = $db->query("SELECT * FROM aa_materias WHERE carrera = ? AND anio = ? AND institucion_id = ? ORDER BY materia ASC", [$carrera, $anio, $instId])->results();

$JsonMaterias = json_encode($materias);

?>
<aca>

<div id="jsonResponseM"><?php echo $JsonMaterias; ?></div>

<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>