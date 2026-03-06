<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}



$id_cuatrimestres = Input::get('idcuat');
$id_alumno = Input::get('alumno');
$id_materia = Input::get('idmat');



$instId = getInstitucionId();
if ($instId === 0) { die('Sin permisos.'); }
//CONSULTA PARA OBTENER EL ID DE EQUIVALENCIAS
$equivalencias = $db->query("SELECT aa_equivalencias.id
                            FROM aa_equivalencias
                            WHERE aa_equivalencias.alumno = ? AND aa_equivalencias.materia = ? AND aa_equivalencias.institucion_id = ?", [$id_alumno, $id_materia, $instId])->results();
foreach ($equivalencias as $record){
    $id_eq = $record->id;    
}


//CONSULTA PARA OBTENER EL ID DE ACREDITACION
$acreditacion = $db->query("SELECT aa_acreditacion.id
                            FROM aa_acreditacion
                            WHERE aa_acreditacion.alumno = ? AND aa_acreditacion.materia = ? AND aa_acreditacion.institucion_id = ?", [$id_alumno, $id_materia, $instId])->results();
foreach ($acreditacion as $record2){
    $id_acre = $record2->id;    
}


$db->query("DELETE FROM aa_cuatrimestres WHERE id = ? AND institucion_id = ?", [$id_cuatrimestres, $instId]);
$db->query("DELETE FROM aa_equivalencias WHERE id = ? AND institucion_id = ?", [$id_eq, $instId]);
$db->query("DELETE FROM aa_acreditacion WHERE id = ? AND institucion_id = ?", [$id_acre, $instId]);


?>