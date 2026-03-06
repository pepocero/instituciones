<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


if(Input::exists()){
    $idCarrera = (int) Input::get('idCarrera'); 
    $orderJSON = Input::get('order');
    $json = str_replace('&quot;', '"', $orderJSON);
    $order = json_decode($json, true);
      
    $instId = getInstitucionId();
    if ($instId === 0) { exit; }
    foreach ($order as $row) {
        $posicion = (int)$row['index'];
        $idMateria = (int)$row['id'];
        $db->query("UPDATE aa_materias SET orden = ? WHERE id = ? AND carrera = ? AND institucion_id = ?", [$posicion, $idMateria, $idCarrera, $instId]);
    }

}
?>
