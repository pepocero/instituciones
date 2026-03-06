<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$data = Input::get('data');
$profesor = Input::get('id');


echo $data;
echo "<br>";


$json = str_replace('&quot;', '"', $data);
$decoded = json_decode($json);



$instId = getInstitucionId();
if ($instId === 0) { die('Sin permisos.'); }
foreach ($decoded as $key) {

	$materia = $key->id;
	

	$fields=array(
	'materia'=>$materia, 
	'profesor'=>$profesor,
	'institucion_id'=>$instId);

	$db->insert('aa_profesor_materia',$fields);

}

//$db->query("UPDATE aa_materias SET materia = '$data' WHERE id = $id");


?>

<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>