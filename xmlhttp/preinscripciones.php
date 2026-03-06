<?php
//No hay que ponerle los require porque sino en el data del javascript trae todo el codigo html. De esta forma se obtiene el echo del php solamente
$template_override = 'ajax'; //ESTO HACE USAR OTRO TEMPLATE PARA ESTA HOJA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

if(isset($_POST['id'])){
	$data = Input::get('observaciones');	
  	$id = Input::get('id');
	$instId = getInstitucionId();
	if ($instId === 0) { die('Sin permisos.'); }

	$pre = $db->query("SELECT * FROM aa_preinscripcion WHERE id = ? AND institucion_id = ?", [$id, $instId])->results();
	echo $db->results()[0]->email;

  $db->query("UPDATE aa_preinscripcion SET observaciones = ? WHERE id = ? AND institucion_id = ?", [$data, $id, $instId]);

  //Esto imprime la ruta de la imagen, que es lo que aparece en data del javascript
	//echo $image_name;
}


if(isset($_POST['fecha'])){

	$fecha = Input::get('fecha');
	$id = Input::get('idal');
	$id_materia = Input::get('idmateria');
	$carrera = Input::get('idcarrera');
	$id_preinscripcion = Input::get('idpre');
	$instId = getInstitucionId();
	if ($instId === 0) { die('Sin permisos.'); }

	//ACA SE INSCRIBE A LAS MATERIAS:		
	$fields=array(
		'fecha'=>$fecha, 
		'alumno'=>$id, 
		'materia'=>$id_materia, 
		'carrera'=>$carrera,
		'institucion_id'=>$instId
		); 

		$db->insert('aa_cuatrimestres',$fields);

	//ACA SE RELLENA LA TABLA EQUIVALENCIAS
	$fields2=array(								 
		'alumno'=>$id, 
		'materia'=>$id_materia,
		'institucion_id'=>$instId
		); 
	$db->insert('aa_equivalencias',$fields2);

	//ACA SE RELLENA LA TABLA ACREDITACION
	$fields3=array(								 
		'alumno'=>$id, 
		'materia'=>$id_materia,
		'institucion_id'=>$instId
		); 
	$db->insert('aa_acreditacion',$fields3);

	//ACA SE AGREGA A LA COLUMNA OBSERVACIONES LA FRASE "INSCRIPCIÓN VALIDADA. Estás inscripto en la materia"
	$db->query("UPDATE aa_preinscripcion SET observaciones = 'INSCRIPCIÓN VALIDADA' WHERE id = ? AND institucion_id = ?", [$id_preinscripcion, $instId]);
	//ACA LE CAMBIO EL ESTADO DE LA PREINSCRIPCION A 1
	$db->query("UPDATE aa_preinscripcion SET inscripto = 1 WHERE id = ? AND institucion_id = ?", [$id_preinscripcion, $instId]);
}
?>
