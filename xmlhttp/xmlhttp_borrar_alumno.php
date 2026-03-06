<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$id = htmlspecialchars(Input::get('id'));
$instId = getInstitucionId();
if ($instId === 0) { die('Sin permisos.'); }
$db->query("DELETE FROM aa_alumnos WHERE id = ? AND institucion_id = ?", [$id, $instId]);
//$db->delete("aa_alumnos", ["id","=","$id"]);


print_r($db->errorInfo());

?>







<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>

