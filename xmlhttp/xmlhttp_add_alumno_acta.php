<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$getfecha = Input::get('fecha');


$format = str_replace('/', '-', $getfecha);
$fecha = date("Y-m-d", strtotime($format));

echo "$fecha";

$materia = Input::get('materia');
$alumno = Input::get('alumno');
$escrito = 0;
$oral = 0;
$final = 0;
$instId = getInstitucionId();
if ($instId === 0) { die('Sin permisos.'); }

$fields=array(
                    'fecha'=>$fecha,
                    'alumno'=>$alumno, 
                    'materia'=>$materia,
                    'escrito'=>$escrito, 
                    'oral'=>$oral, 
                    'final'=>$final,
                    'institucion_id'=>$instId
                    );

        $db->insert('aa_notas_finales',$fields);

?>





<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>		

