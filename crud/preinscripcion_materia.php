<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}



		$fecha = Input::get('fecha');
		$alumno = Input::get('alumno');
		$materia = Input::get('materia');
		$carrera = Input::get('carrera');
		// $cuat1 = 0;
		// $cuat2 = 0;
		// $recup = 0;
		// echo "Json: $json <br>";
		// echo "Fecha: $fecha <br>";
		// echo "Alumno: $idAlumno <br>";		
		// echo "Carrera: $idCarrera <br>";
		// echo "------------------------ <br>";

		//$fecha = date("Y/m/d");
		



							$instId = getInstitucionId();
		if ($instId === 0) { die('Sin permisos.'); }
		$fields=array(
								'fecha'=>$fecha, 
								'alumno'=>$alumno, 
								'materia'=>$materia, 
								'carrera'=>$carrera,
								'institucion_id'=>$instId
								); 

								$db->insert('aa_preinscripcion',$fields);

							
							



 //echo "<a href='../php/alumno_ficha.php?id=$idAlumno' class='btn btn-primary'>Volver al legajo del alumno </a>";


	
?>


<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>