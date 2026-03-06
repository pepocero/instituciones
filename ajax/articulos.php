<?php
//Al usar este template en el data del javascript no trae todo el codigo html
//$template_override = 'ajax'; //ESTO HACE USAR OTRO TEMPLATE PARA ESTA HOJA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}



$instId = getInstitucionIdForRead();
$articulos = $db->query("SELECT * FROM aa_blog WHERE institucion_id = ? ORDER BY fecha DESC", [$instId])->results();
echo json_encode($articulos, JSON_UNESCAPED_UNICODE);
?>