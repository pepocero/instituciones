<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}



if(isset($_POST)) {

	$Nombre = Input::get('nombre');
	$Apellido = Input::get('apellido');
	$DNI = Input::get('dni');
	$CUIL = Input::get('cuil');
	$Fecha_Nac = Input::get('fecha_nac');
	$Telefono = Input::get('telefono');
	$Celular = Input::get('celular');
	$Direccion = Input::get('direccion');
	$C_Nacimiento = Input::get('c_nacimiento');
	$CP = Input::get('cp');
	$C_Residencia = Input::get('c_residencia');
	$Email = Input::get('email');
	$Sexo = Input::get('sexo');

	$instId = getInstitucionId();
	if ($instId === 0) { die('Sin permisos.'); }
	//Comprobar si el dni ya existe en la base de datos
	$existe = $db->query("SELECT dni FROM aa_profesores WHERE dni = ? AND institucion_id = ?", [$DNI, $instId])->count();
	//Si no existe, insertar
	if($existe == 0){
		//echo "El dni no existe";
		$fields=array(
		'nombre'=>$Nombre, 
		'apellido'=>$Apellido, 
		'dni'=>$DNI,
		'cuil'=>$CUIL,
		'institucion_id'=>$instId,
		'telefono'=>$Telefono, 
		'celular'=>$Celular,
		'fecha_nac'=>$Fecha_Nac, 	 
		'direccion'=>$Direccion, 
		'c_nacimiento'=>$C_Nacimiento, 
		'cp'=>$CP, 
		'c_residencia'=>$C_Residencia, 
		'email'=>$Email, 
		'sexo'=>$Sexo); //column_name=>entry

		$db->insert('aa_profesores',$fields);

		// Despues de insertar, vuelve a alta_profesores.php
		Redirect::to('../php/alta_profesores.php');
	} else {
		//redirect a alta_profesores.php con mensaje de error
		Redirect::to('../php/alta_profesores.php?error=1');
	}


	

}



?>

