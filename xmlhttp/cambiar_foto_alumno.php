<?php
//$template_override = 'ajax'; //OBLIGA A USAR EL TEMPLATE AJAX QUE NO DEVUELVE NINGUN CODIGO HTML EN EL DATA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

if(isset($_POST['image']))
{
	$data = $_POST['image'];	
   $id_alumno = $_POST['id_alumno'];

	$image_array_1 = explode(";", $data);	

	$image_array_2 = explode(",", $image_array_1[1]);

	$data = base64_decode($image_array_2[1]);

	$image_name = '../images/profiles/' . time() . '.png';

   

	file_put_contents($image_name, $data);

  //Aca le pongo para que guarde la imagen en la base de datos
  $instId = getInstitucionId();
  if ($instId === 0) { die('Sin permisos.'); }
  $db->query("UPDATE aa_alumnos SET imagen = ? WHERE id = ? AND institucion_id = ?", [$image_name, $id_alumno, $instId]);

  //Esto imprime la ruta de la imagen, que es lo que aparece en data del javascript
	echo $image_name;
}

?>
