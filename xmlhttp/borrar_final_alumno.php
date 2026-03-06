<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$matid = Input::get('matid');
$instId = getInstitucionId();
if ($instId === 0) { die('Sin permisos.'); }
$db->query("DELETE FROM aa_notas_finales WHERE id = ? AND institucion_id = ?", [$matid, $instId]);


?>


