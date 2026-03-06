<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$idpre = Input::get('idpre');
$data = Input::get('data');
$instId = getInstitucionId();
if ($instId === 0) { die('Sin permisos.'); }
$db->query("UPDATE aa_preinscripcion SET observaciones = ? WHERE id = ? AND institucion_id = ?", [$data, $idpre, $instId]);


?>


<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>