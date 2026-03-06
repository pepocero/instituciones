<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$data = Input::get('data');
$id = (int) Input::get('id');
$instId = getInstitucionId();
if ($instId === 0) { die('Sin permisos.'); }
echo $data;
echo "<br>";
echo $id;

$db->query("UPDATE aa_materias SET materia = ? WHERE id = ? AND institucion_id = ?", [$data, $id, $instId]);


?>


