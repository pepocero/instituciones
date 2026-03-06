<?php
//Al usar este template en el data del javascript no trae todo el codigo html
//$template_override = 'ajax'; //ESTO HACE USAR OTRO TEMPLATE PARA ESTA HOJA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}



    $id = Input::get('id');
    //echo $id;

    $instId = getInstitucionIdForRead();
    $preinscripcion = $db->query("SELECT aa_preinscripcion.id, aa_preinscripcion.fecha, aa_preinscripcion.materia AS idmateria, aa_preinscripcion.carrera AS idcarrera, aa_materias.materia, aa_carreras.carrera, aa_preinscripcion.observaciones
    FROM aa_preinscripcion, aa_materias, aa_carreras
    WHERE aa_preinscripcion.materia = aa_materias.id AND aa_preinscripcion.carrera = aa_carreras.id AND aa_preinscripcion.alumno = ?
    AND aa_preinscripcion.institucion_id = ? AND aa_materias.institucion_id = ? AND aa_carreras.institucion_id = ?", [$id, $instId, $instId, $instId])->results();

    echo json_encode($preinscripcion, JSON_UNESCAPED_UNICODE);
    


?>