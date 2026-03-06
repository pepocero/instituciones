<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


if(Input::exists()){	
    $id = Input::get('id');

    $instId = getInstitucionIdForRead();
    $datos = $db->query("SELECT * FROM aa_profesores WHERE id = ? AND institucion_id = ?", [$id, $instId])->results();

    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
}
?>