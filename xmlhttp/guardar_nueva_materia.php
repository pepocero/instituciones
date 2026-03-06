<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$carrera = Input::get('car');
$anio = Input::get('anio');
$materia = Input::get('name');
$instId = getInstitucionId();
if ($instId === 0) { die('Sin permisos.'); }
$fields=array(
	'materia'=>$materia, 
	'carrera'=>$carrera, 
	'anio'=>$anio,
	'institucion_id'=>$instId);

$db->insert('aa_materias',$fields);




?>