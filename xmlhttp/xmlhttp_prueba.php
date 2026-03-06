<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}



$fecha = Input::get('sendFecha');
$id = Input::get('sendAlumno');
$mat = Input::get('sendMateria');
$carrera = Input::get('sendCarrera');
$instId = getInstitucionIdForRead();

$fecha = strtotime($fecha);

$datosAlumno = $db->query("SELECT * FROM aa_alumnos WHERE id = ? AND institucion_id = ?", [$id, $instId])->results();

foreach ($datosAlumno as $key) {
	$nombreApellido = $key->nombre.", ".$key->apellido;
	$dni = $key->dni;
	
}

$labelMat = $db->query("SELECT materia FROM aa_materias WHERE id = ? AND institucion_id = ?", [$mat, $instId])->results();
foreach ($labelMat as $m) {
	$matName = $m->materia;
}

// echo "Alumno: ".$id.". ".$nombreApellido."<br/>".
// "Fecha: ".$fecha."<br/>".
// "Materia: ".$matName."<br/>".
// "Carrera: ".$carrera."<br/>";

echo "<center><h2 class='animate__animated animate__pulse animate__infinite'>Comprobando correlativas...</h2></center>";

$cursada = $db->query("SELECT * FROM aa_cuatrimestres WHERE materia = ? AND alumno = ? AND institucion_id = ?", [$mat,$id,$instId])->results();




function checkMateria ($param){
	if (!empty($param)) {	
		foreach($param as $value) {	
			
			$materia ="";
			if (!isset($value->$materia)) {
				//echo "<br/>Ya está apuntado a la materia";
				return true;
			}
		}
		}else{
			//echo "<br/> La Consulta esta vacia, quiere decir que no hay una materia con ese id en la consulta. Por lo tanto se puede apuntar a esa materia";
			return false;
		}
}

function checkCursada ($param){	

	if (empty($param)) {	

		return "nodata";

	}else{
		
		foreach ($param as $key) {
			$cuat1 = $key->cuat1;
			$cuat2 = $key->cuat2;			
		}

		if ($cuat1 >= 4 && $cuat2 >= 4) {
			return array("cursada",$cuat1,$cuat2);
		}else{
			return array("nocursada",$cuat1,$cuat2);
		}
	}
}


$checkMateria= checkMateria($cursada);



if ($checkMateria == true){
	echo "<center>
	<div class='alert alert-danger col-md-6' role='alert'>
		<h3>Ya está apuntado a la materia</h3><br/>
	</div>
	</center>";
}else{
	// echo "<br/><center>
	// <div class='alert alert-primary col-md-6' role='alert'>
	// 	<h3>Se puede apuntar a esa materia</h3><br/>
	// </div>
	// </center><br/>";

	$correlativa = $db->query("SELECT * FROM aa_correlativas WHERE materia = ? AND institucion_id = ?", [$mat, $instId])->results();
	//Con el coun sacamos la cantidad de correlativas
	$cantCorr = count($correlativa);
	//echo "<br/>Cantidad de correlativas: ".$cantCorr."<br/>";

	/* Si la cantidad de correlativas es 0 es porque no tiene correlativas, entonces lo inscribís */
	if ($cantCorr == 0) {
		echo "
		<center>
	<div class='alert alert-primary col-md-6' role='alert'>
		<h3>Se puede apuntar a la materia ".$matName."</h3><br/>
		<button id='btnInscribir' class='btn btn-danger'>Inscribir a Materia</button>
	</div>
	</center>";
	//Si no es 0 es porque tiene algunas. Ahi hay que ver si las tiene todas aprobadas

	}else{
		$array = array();
		foreach ($correlativa as $value){
			
			$cor = $value->correlativa;		
			
			$cursed = $db->query("SELECT materia, cuat1,cuat2 FROM aa_cuatrimestres WHERE materia = ? AND alumno = ? AND institucion_id = ?", [$cor,$id,$instId])->results();
				
				foreach ($cursed as $k){
					
						/* Aca si tiene correlativas , con la consulta de CADA correlativa vas comparando con el foreach si cada correlativa
						está aprobada. Para eso se mira si el cua1 y el cuat2 tienen nota mayor de 4, si es asi, es porque tiene la cursada 
						de esa materia aprobada.
						*/
						if ($k->cuat1 >= 4 && $k->cuat2 >= 4){
							//En un array se guarda la materia correlativa
							array_push($array,$k->materia);
							//$array=array('materia'=>$k->materia, 'cuat1'=>$k->cuat1, 'cuat2'=>$k->cuat2); 
							
						
						}
				}
			
		}
			//Contamos la cantidad de materias en el array. 
			$cantArray = count($array);
			echo "<br/>";
			echo json_encode($array);
			echo "<br/>Count del array: ".$cantArray;
		// Aca fuera del foreach comparas la cantidad de correlativas con la cantidad del array. Si hay tres correlativas 
		//y el array tiene tres elementos quiere decir que las 3 materias las curso. 
		//Y con el if del $k obtenes si estan aprobadas o no.... o sea:
			
			if ($cantCorr == $cantArray) {
				echo "<br/>Tiene aprobadas todas las correlativas. Se puede inscribir <br/>";
				echo "<center><button id='btnInscribir' class='btn btn-danger'>Inscribir a Materia</button></center>";

			}else{
				echo "<center>
				<div class='alert alert-danger col-md-6' role='alert'>
					<br/><h3>No tiene aprobadas todas las correlativas</h3><br/>
				</div>
				</center>";
			}
	}
}








?>



<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>




<script type="text/javascript">



var botonInscribir = !!document.getElementById("btnInscribir"); //Aca compruebo si existe el botonInscribir
if (botonInscribir) {

	//Boton Inscribir
	document.getElementById("btnInscribir").addEventListener("click", function(){	
		let alumno = <?php echo $id; ?>;
	let materia = <?php echo $mat; ?>;
	let carrera = <?php echo $carrera; ?>;
	let fecha = <?php echo $fecha; ?>;
	//Parece que al poner la fecha como viene de php, al tener guiones lo toma como signo menos y resta los caracteres... asi que lo pase a timestamp 
	//y aca lo paso a fecha
	var date = moment.unix(fecha).format("YYYY-MM-DD");

	let text = "¿Está seguro de inscribir al alumno a la materia?";

	if (confirm(text) == true) {
		var xmlhttp = new XMLHttpRequest();
		xmlhttp.onreadystatechange = function() {
		if (this.readyState == 4 && this.status == 200) {
			alert("Materia Inscripta");
			window.location.href="../php/inscripcion_materias.php";
		}
		};
		xmlhttp.open("GET","../crud/inscripcion_materias.php?fecha="+date+"&alumno="+alumno+"&materia="+materia+"&carrera="+carrera,true);
		xmlhttp.send();
	}else{
		console.log("canceled");
	}


	});
}

</script>