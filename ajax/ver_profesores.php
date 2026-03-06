<?php
//No hay que ponerle los require porque sino en el data del javascript trae todo el codigo html. De esta forma se obtiene el echo del php solamente
//$template_override = 'ajax'; //ESTO HACE USAR OTRO TEMPLATE PARA ESTA HOJA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$instId = getInstitucionIdForRead();
$profesor = $db->query("SELECT * FROM aa_profesores WHERE institucion_id = ? ORDER BY apellido", [$instId])->results();

echo json_encode($profesor, JSON_UNESCAPED_UNICODE);

?>