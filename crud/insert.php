<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$instId = getInstitucionId();
if ($instId === 0) { die('Sin permisos.'); }
$alumnos = $db->query("SELECT dni FROM aa_alumnos WHERE institucion_id = ?", [$instId])->results();


if(isset($_POST)) {
	$Nombre = Input::get('nombre');
	$Apellido = Input::get('apellido');
	$DNI = Input::get('dni');
	$Fecha_Nac = Input::get('fecha_nac');
	$Telefono_contacto = Input::get('telefono_contacto');
	$Vinculo = Input::get('vinculo');	
	$c_nacimiento = Input::get('input_nac');
	$Telefono = Input::get('telefono');
	$Direccion = Input::get('direccion');
	$CP = Input::get('cp');
	$c_residencia = Input::get('input_resid');
	$Email = Input::get('email');
	$Sexo = Input::get('sexo');
	$Regular = Input::get('regular');


//echo all post variables
echo $Nombre;
echo "<br>";
echo $Apellido;
echo "<br>";
echo $DNI;
echo "<br>";
echo $Fecha_Nac;
echo "<br>";
echo $Telefono_contacto;
echo "<br>";
echo $Vinculo;
echo "<br>";
echo $c_nacimiento;
echo "<br>";
echo $Telefono;
echo "<br>";
echo $Direccion;
echo "<br>";
echo $CP;
echo "<br>";
echo $c_residencia;
echo "<br>";
echo $Email;
echo "<br>";
echo $Sexo;
echo "<br>";
echo $Regular;
echo "<br>";


foreach($alumnos as $a){
	if($a->dni == $DNI){
		$duplicated = true;
	}
}

if($duplicated){
	Redirect::to('../modales/modal_duplicated.php');
}else{
	$fields=array(
	'nombre'=>$Nombre, 
	'apellido'=>$Apellido, 
	'dni'=>$DNI, 
	'fecha_nac'=>$Fecha_Nac,
	'institucion_id'=>$instId,
	'telefono_contacto'=>$Telefono_contacto,
	'vinculo'=>$Vinculo,
	'c_nacimiento'=>$c_nacimiento, 
	'telefono'=>$Telefono, 
	'direccion'=>$Direccion, 
	'cp'=>$CP,
	'c_residencia'=>$c_residencia,
	'email'=>$Email, 
	'sexo'=>$Sexo, 
	'regular'=>$Regular); //column_name=>entry

$db->insert('aa_alumnos',$fields);


// VOLVER
Redirect::to('../modales/modal_alta.php');


}

}
?>

