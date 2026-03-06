<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


	$col = htmlspecialchars(Input::get('col'));
	$id = (int) Input::get('id');
	$value = htmlspecialchars(Input::get('value'));
	$instId = getInstitucionId();
	if ($instId === 0) { die('Sin permisos.'); }
		
	//CONDICIONES DE LA TABLA CUATRIMESTRES
	if ($col == "condicion") {
		$db->query("UPDATE aa_cuatrimestres SET condicion=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}
	/*
	Aca antes obtenia el nombre de la condicion y tenia que convertir cada una a su id correspondiente. Ahora con la modificacion de los select de Tabulator, obtengo directamente el id, asi que esto no es necesario. Igual no lo borro por las dudas...
	if ($col == "condicion") {
		if ($value == "regular") {
			$value = 1;
			$db->query("UPDATE aa_cuatrimestres SET condicion='$value' WHERE id = $id");
		}elseif ($value == "libre") {
			$value = 2;
			$db->query("UPDATE aa_cuatrimestres SET condicion='$value' WHERE id = $id");

		}elseif ($value == "promocion directa") {
			$value = 3;
			$db->query("UPDATE aa_cuatrimestres SET condicion='$value' WHERE id = $id");

		}elseif ($value == "equivalencia") {
			$value = 4;
			$db->query("UPDATE aa_cuatrimestres SET condicion='$value' WHERE id = $id");

		}elseif ($value == "final acreditado") {
			$value = 6;
			$db->query("UPDATE aa_cuatrimestres SET condicion='$value' WHERE id = $id");

		}else {
			$value = 7;
			$db->query("UPDATE aa_cuatrimestres SET condicion='$value' WHERE id = $id");
		}
	}
	*/

	if ($col == "division") {
		$db->query("UPDATE aa_cuatrimestres SET division=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}

	if ($col == "profesor") {
		$db->query("UPDATE aa_cuatrimestres SET docente=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}
//FECHA DE INSCRIPCION -->
	if ($col == "fecha") {
		$db->query("UPDATE aa_cuatrimestres SET fecha=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}

	if ($col == "fechacuat1") {
		$db->query("UPDATE aa_cuatrimestres SET fechacuat1=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}


	if ($col == "cuat1") {
		$db->query("UPDATE aa_cuatrimestres SET cuat1=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}

	if ($col == "fechacuat2") {
		$db->query("UPDATE aa_cuatrimestres SET fechacuat2=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}

	if ($col == "cuat2") {
		$db->query("UPDATE aa_cuatrimestres SET cuat2=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}

	if ($col == "fecharecup") {
		$db->query("UPDATE aa_cuatrimestres SET fecharecup=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}

	if ($col == "recup") {
		$db->query("UPDATE aa_cuatrimestres SET recup=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}

	if ($col == "sinfinal") {
		$db->query("UPDATE aa_cuatrimestres SET sinfinal=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}
	
	if ($col == "ano_lectivo") {
		$db->query("UPDATE aa_cuatrimestres SET ano_lectivo=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}

   

	

?>

