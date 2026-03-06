<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$matid = (int) Input::get('matid');
$fecha = Input::get('fecha');
$instId = getInstitucionId();
if ($instId === 0) { die('Sin permisos.'); }

echo "id Materia: $matid <br>";
echo "Fecha: $fecha";


$db->query("DELETE FROM aa_notas_finales WHERE fecha = ? AND materia = ? AND institucion_id = ?", [$fecha, $matid, $instId]);

echo $db->errorString();

?>






<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>