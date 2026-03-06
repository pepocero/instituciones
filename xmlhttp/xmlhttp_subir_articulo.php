<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$fecha = Input::get('fecha');
$titulo = Input::get('titulo');
$contenido = Input::get('editordata');
$instId = getInstitucionId();
if ($instId === 0) { die('Sin permisos.'); }

$fields=array(
	'fecha'=>$fecha, 
	'titulo'=>$titulo, 
	'contenido'=>$contenido,
	'institucion_id'=>$instId);

$db->insert('aa_blog',$fields);



Redirect::to('../php/publicar.php');

?>



<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>