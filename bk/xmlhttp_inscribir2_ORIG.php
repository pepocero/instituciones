<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}



$fecha = Input::get('sendFecha');
$id = Input::get('sendAlumno');
$json = Input::get('sendMateria');
$carrera = Input::get('sendCarrera');
$IdPre = Input::get('sendIdPre');
$condicionFoba = Input::get('sendCond');

//echo "<br>".$IdPre."<br>"; 

//Si el valor de IdPre es diferente de cero entonces quiere decir que viene con un valor determinado y es el que hay que eliminar
if ($IdPre != 0) {
	$db->deleteById("aa_preinscripcion", $IdPre);
}
//$fecha = strtotime($fecha);

//$mat = 1;



$datosAlumno = $db->query("SELECT * FROM aa_alumnos WHERE id = ?", [$id])->results();

foreach ($datosAlumno as $key) {
	$nombreApellido = $key->nombre.", ".$key->apellido;
	$dni = $key->dni;
	
}



// echo "Alumno: ".$id.". ".$nombreApellido."<br/>".
// "Fecha: ".$fecha."<br/>".
// "Materia: ".$matName."<br/>".
// "Carrera: ".$carrera."<br/>";

echo "<a href='../php/inscripcion_materias.php?alumno=$id' class='btn btn-warning'><i class='fas fa-angle-double-left'></i>  Volver a la página de Inscripciones</a>";

echo "<center><h2>Comprobando correlativas...</h2></center>";

//$cursada = $db->query("SELECT * FROM aa_cuatrimestres WHERE materia = ? AND alumno = ?", [$mat,$id])->results();


//Esto no se que hace pero sin esto no funciona
$json = str_replace('&quot;', '"', $json);
//Esto convierte el json en un array
$array_materias = json_decode($json);



function alerta ($materia, $alerta){	

	if ($alerta == "inscripto") {
		echo "	<center>
					<div class='alert alert-danger col-md-6' role='alert'>
						<h3>Ya está inscripto a la materia: $materia</h3>		
					</div>
				</center>";
	}elseif($alerta == "inscribir") {
		echo "	<center>
					<div class='alert alert-primary col-md-6' role='alert'>
						<h3>Se ha inscripto a la materia: $materia</h3>						
					</div>
				</center>";

	}elseif($alerta == "aprobada") {
		echo "	<center>
					<div class='alert alert-primary col-md-6' role='alert'>
						<h3>Tiene aprobadas todas las correlativas. Se procede a inscribir a la materia $materia</h3>
					</div>
				</center>";
	}elseif($alerta == "desaprobada") {		

				
				echo	"<center>
							<div class='alert alert-danger col-md-6' role='alert'>
								<br/><h3> $materia </h3>
									<h4>No tiene aprobadas todas las correlativas</h4>				
							</div>
						</center>";
	}
}





//ESTE FOREACH RECORRE EL ARRAY DE MATERIAS
foreach ($array_materias as $mat) {
		
			$id_materia = $mat->id;
			$matName = $mat->materia;
			//echo $mat->materia;

			

			//Con esta consulta obtengo las materias a las que esta inscripto. Hago esta consulta asi obtengo los nombres de las materias
			$cursada = $db->query("SELECT aa_cuatrimestres.materia AS id, aa_materias.materia
									FROM aa_cuatrimestres, aa_materias
									WHERE aa_cuatrimestres.materia = ? AND aa_cuatrimestres.alumno = ? AND aa_cuatrimestres.materia = aa_materias.id
									", [$id_materia,$id])->results();
			
			//Si la consulta NO esta vacía, quiere decir que hay materias en las que esta inscripto. Así que recorro cada elemento de la consulta cursada y le imprimo el mensaje de que ya está apuntado
			if (!empty($cursada)) {		
				foreach($cursada as $val) {
					
					alerta ($val->materia,"inscripto");
				}
				
			}elseif($condicionFoba == 8){
				//Aca mira si la condicion es 8 entonces lo apunta directamente
				//ACA SE INSCRIBE
					alerta ($matName,"inscribir");
					
					//ACA SE INSCRIBE A LAS MATERIAS:		
					$fields=array(
						'fecha'=>$fecha, 
						'alumno'=>$id, 
						'materia'=>$id_materia, 
						'carrera'=>$carrera
						); 

						$db->insert('aa_cuatrimestres',$fields);

					//ACA SE RELLENA LA TABLA EQUIVALENCIAS
					$fields2=array(								 
						'alumno'=>$id, 
						'materia'=>$id_materia,
						); 
					$db->insert('aa_equivalencias',$fields2);

					//ACA SE RELLENA LA TABLA ACREDITACION
					$fields3=array(								 
						'alumno'=>$id, 
						'materia'=>$id_materia,
						); 
					$db->insert('aa_acreditacion',$fields3);
				

			}else{
					// Si la consulta está vacia, quiere decir que no existe en la tabla de cuatrimestres, por lo tanto tengo el id de cada materia para ir apuntandolo...
					
	//ACA EMPIEZA LA COMPROBACION DE CORRELATIVAS

	$correlativa = $db->query("SELECT * FROM aa_correlativas WHERE materia = ?", [$id_materia])->results();
	//Con el count sacamos la cantidad de correlativas
	$cantCorr = count($correlativa);
	//echo "<br/>Cantidad de correlativas: ".$cantCorr."<br/>";

	/* Si la cantidad de correlativas es 0 es porque no tiene correlativas, entonces lo inscribís */
	if ($cantCorr == 0) {

		//ACA LA MATERIA ES LA QUE VIENE DEL FOREACH DEL ARRAY DE MATERIAS ( $id_materia , $matName ), EL PRIMERO. NO ES EL FOREACH DE CURSADA!!!

		//ACA SE INSCRIBE
		alerta ($matName,"inscribir");
		
		//ACA SE INSCRIBE A LAS MATERIAS:		
		$fields=array(
			'fecha'=>$fecha, 
			'alumno'=>$id, 
			'materia'=>$id_materia, 
			'carrera'=>$carrera
			); 

			$db->insert('aa_cuatrimestres',$fields);

		//ACA SE RELLENA LA TABLA EQUIVALENCIAS
		$fields2=array(								 
			'alumno'=>$id, 
			'materia'=>$id_materia,
			); 
		$db->insert('aa_equivalencias',$fields2);

		//ACA SE RELLENA LA TABLA ACREDITACION
		$fields3=array(								 
			'alumno'=>$id, 
			'materia'=>$id_materia,
			); 
		$db->insert('aa_acreditacion',$fields3);

		


	//Si no es 0 es porque tiene algunas. Ahi hay que ver si las tiene todas aprobadas

	}else{
		$array = array();
		foreach ($correlativa as $value){
			
			$cor = $value->correlativa;		
			
			$cursed = $db->query("SELECT condicion, materia, cuat1,cuat2, recup FROM aa_cuatrimestres WHERE materia = ? AND alumno = ?", [$cor,$id])->results();
				
			
				foreach ($cursed as $k){

					$condicion = $k->condicion;
					
						/* Aca si tiene correlativas , con la consulta de CADA correlativa vas comparando con el foreach si cada correlativa
						está aprobada. Para eso se mira si el cuat1 y el cuat2 tienen nota mayor de 4, si es asi, es porque tiene la cursada 
						de esa materia aprobada.
						*/

					//Aca le agregue el if de la condicion 1 y 2
					//Si la condicion es "Regular" mira que tengas los cuatrimestres aprobados
					if ($condicion == 1 ) {	
						if ($k->cuat1 >= 4 && $k->cuat2 >= 4){
							//En un array se guarda la materia correlativa
							array_push($array,$k->materia);
							//tambien se puede hacer asi: $array=array('materia'=>$k->materia, 'cuat1'=>$k->cuat1, 'cuat2'=>$k->cuat2); 
							
						
						}elseif ($k->cuat1 < 4 && $k->cuat2 < 4 && $k->recup >= 4) {
							array_push($array,$k->materia);

						}elseif ($k->cuat1 < 4 && $k->cuat2 >= 4 && $k->recup >= 4) {							
							array_push($array,$k->materia);

						}elseif ($k->cuat1 >= 4 && $k->cuat2 < 4 && $k->recup >= 4) {
							array_push($array,$k->materia);
						}
					//Si la condicion es "Libre" entonces mira que tengas la nota final mayor que 4
					}elseif ($condicion == 2){
						// array_push($array,$k->materia);
						$libre = $db->query("SELECT final FROM aa_acreditacion WHERE materia = ? AND alumno = ?", [$cor,$id])->results();
						foreach ($libre as $q){
							$final = $q->final;
						}
						if ($final >=4){
							array_push($array,$k->materia);
						}
					//Acá se fija si la condicion es por equivalencia, que es la condicion 4, y mira que la nota sea mayor o igual a 4	
					}elseif ($condicion == 4){
						$equivalencia = $db->query("SELECT * FROM aa_equivalencias WHERE materia = ? AND alumno = ?", [$cor,$id])->results();
						foreach ($equivalencia as $eq){
							$nota = $eq->nota;
						}
						if ($nota >=4){
							array_push($array,$k->materia);
						}

					}
				}
			
		}
			//Contamos la cantidad de materias en el array. 
			$cantArray = count($array);
			
		/* Aca fuera del foreach comparas la cantidad de correlativas con la cantidad del array. Si hay tres correlativas 
		y el array tiene tres elementos quiere decir que las 3 materias las curso. 
		Y con el if anterior del $k obtenes si estan aprobadas o no.... o sea:*/
			
			if ($cantCorr == $cantArray) {				
				alerta ($matName,"aprobada");

				//ACA SE INSCRIBE A LAS MATERIAS SI TIENE LAS CORRELATIVAS APROBADAS:		
				$fields=array(
					'fecha'=>$fecha, 
					'alumno'=>$id, 
					'materia'=>$id_materia, 
					'carrera'=>$carrera
					); 

					$db->insert('aa_cuatrimestres',$fields);

				//ACA SE RELLENA LA TABLA EQUIVALENCIAS
				$fields2=array(								 
					'alumno'=>$id, 
					'materia'=>$id_materia,
					); 
				$db->insert('aa_equivalencias',$fields2);

				//ACA SE RELLENA LA TABLA ACREDITACION
				$fields3=array(								 
					'alumno'=>$id, 
					'materia'=>$id_materia,
					); 
				$db->insert('aa_acreditacion',$fields3);

			}else{
				alerta ($matName,"desaprobada");
				
			}
	}



}
			
			
			
		} //FIN FOREACH ARRAY MATERIAS
















?>



<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>




<script type="text/javascript">



</script>