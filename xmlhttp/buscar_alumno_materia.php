<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$id = Input::get('id');
$instId = getInstitucionIdForRead();
echo $id;

$data = $db->query("SELECT CONCAT(aa_alumnos.nombre, ' ', aa_alumnos.apellido) AS nombre_completo, aa_alumnos.dni
FROM aa_alumnos, aa_cuatrimestres
WHERE aa_cuatrimestres.alumno = aa_alumnos.id AND aa_cuatrimestres.materia = ? AND aa_alumnos.institucion_id = ? AND aa_cuatrimestres.institucion_id = ?", [$id, $instId, $instId])->results();

$jsonData = json_encode($data);


?>

<aca>
<div id="responseData"><?php echo $jsonData; ?></div>




<!--FOOTER-->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>