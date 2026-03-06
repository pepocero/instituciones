<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$newdata = Input::get('newdata');
$id = (int) Input::get('id');
$col = Input::get('col');
$condId = (int) Input::get('condId');
$instId = getInstitucionId();
if ($instId === 0) { die('Sin permisos.'); }

$getnota = $db->query("SELECT nota FROM aa_condiciones WHERE id = ? AND institucion_id = ?", [$condId, $instId])->results();

foreach ($getnota as $key) {
	$nota = $key->nota;
}


$cuatrimestres = $db->query("SELECT * FROM aa_cuatrimestres WHERE id = ? AND institucion_id = ?", [$id, $instId])->results();

	foreach ($cuatrimestres as $record) {
		$cuat1 = $record->cuat1;
		$cuat2 = $record->cuat2;
	}


if ($col == 'cuat1') {

				$cuat1 = $newdata;
				$prom = ($cuat1 + $cuat2) / 2;

					$db->query("UPDATE aa_cuatrimestres SET cuat1 = ? WHERE id = ? AND institucion_id = ?", [$newdata, $id, $instId]);


					if (($condId == 7 || $condId == 3) && $cuat1 >= $nota && $cuat2 >= $nota) {

						$db->query("UPDATE aa_cuatrimestres SET sinfinal = ? WHERE id = ? AND institucion_id = ?", [$prom, $id, $instId]);

					}else{

						$db->query("UPDATE aa_cuatrimestres SET sinfinal = 0 WHERE id = ? AND institucion_id = ?", [$id, $instId]);
					}
}
   



if ($col == 'cuat2') {

					$cuat2 = $newdata;
					$prom = ($cuat1 + $cuat2) / 2;

					$db->query("UPDATE aa_cuatrimestres SET cuat2 = ? WHERE id = ? AND institucion_id = ?", [$newdata, $id, $instId]);


					if (($condId == 7 || $condId == 3) && $cuat1 >= $nota && $cuat2 >= $nota) {

						$db->query("UPDATE aa_cuatrimestres SET sinfinal = ? WHERE id = ? AND institucion_id = ?", [$prom, $id, $instId]);

					}else{

						$db->query("UPDATE aa_cuatrimestres SET sinfinal = 0 WHERE id = ? AND institucion_id = ?", [$id, $instId]);
					}
}





if ($col == 'recup') {
	$db->query("UPDATE aa_cuatrimestres SET recup = ? WHERE id = ? AND institucion_id = ?", [$newdata, $id, $instId]);
}



?>



<!-- <aca>

	<span> newdata: <?php //echo "$newdata"; ?> </span> 
	<br>
	<span> Id: <?php //echo "$id"; ?> </span> 
	<br>
	<span> Columna: <?php //echo "$col"; ?> </span> 
	<br>
	<span> Id Condicion: <?php //echo "$condId"; ?> </span>
	<br>
	<span> Nota: <?php //echo "$nota"; ?> </span> 
	<br>
	<span> Cuat1: <?php // echo "$cuat1"; ?> </span> 
	<br>
	<span> Cuat2: <?php //echo "$cuat2"; ?> </span> 
	<br> -->

