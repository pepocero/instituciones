<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}




$materia = Input::get('sendMateria');
$correlativa = Input::get('sendCorrelativa');
$instId = getInstitucionId();
if ($instId === 0) { die('Sin permisos.'); }

echo "Materia: ".$materia."<br/>"."Correlativa: ".$correlativa."<br/>"."Nombre Materia: ".$nombreMateria."<br/> Nombre Correlativa: ".$nombreCorrelativa;

//ACA SE RELLENA LA TABLA 
$fields=array(
    'materia'=>$materia, 
    'correlativa'=>$correlativa,
    'institucion_id'=>$instId
    
    ); 

    $db->insert('aa_correlativas',$fields);

    Redirect::to('../php/correlativas.php');


?>
