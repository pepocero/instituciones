<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$getfecha = Input::get('fecha');
$fecha = date('Y-m-d',$getfecha);
$materia = Input::get('materia');
$iJson = Input::get('data');
$escrito = 0;
$oral = 0;
$final = 0;
$libro = 0;
$folio = 0;



$instId = getInstitucionId();
if ($instId === 0) { die('Sin permisos.'); }

$array = explode(",", $iJson);// ESTO CONVIERTE LOS VALORES SEPARADOS POR COMAS EN UN ARRAY



//ACA CADA ELEMENTO DEL ARRAY ESTA EN LA VARIABLE $value, ASI QUE POR CADA ELEMENTO SE CREA UN ARRAY PARA INSERTARLO EN LA BASE DE DATOS
foreach ($array as $key => $value) { 

		print_r($value);
        print "<br>";

        $fields=array(
                    'fecha'=>$fecha,
                    'alumno'=>$value, 
                    'materia'=>$materia,
                    'escrito'=>$escrito, 
                    'oral'=>$oral, 
                    'final'=>$final,
                    'libro'=>$libro,
                    'folio'=>$folio,
                    'institucion_id'=>$instId);

        $db->insert('aa_notas_finales',$fields);       

}

?>





<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>		