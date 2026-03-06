<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


	$col = trim((string) Input::get('col'));
	$id = (int) Input::get('id');
	$value = trim((string) Input::get('value'));
	$cuatid = (int) Input::get('cuatid');
	$acreid = (int) Input::get('acreid');
	$instId = getInstitucionId();
	if ($instId === 0) { die('Sin permisos.'); }

    //TABLA ACREDITACION

	// Acreditación desde listado_cuatrimestre (acepta acreid o cuatid para buscar/crear)
	if ($col == "acre_final") {
		$finalVal = ($value === '' || $value === null) ? '0' : $value;
		if ($acreid > 0) {
			$db->query("UPDATE aa_acreditacion SET final=? WHERE id = ? AND institucion_id = ?", [$finalVal, $acreid, $instId]);
		} elseif ($cuatid > 0) {
			$cuat = $db->query("SELECT alumno, materia FROM aa_cuatrimestres WHERE id = ? AND institucion_id = ?", [$cuatid, $instId])->results();
			if (!empty($cuat)) {
				$alumno = $cuat[0]->alumno;
				$materia = $cuat[0]->materia;
				$acre = $db->query("SELECT id FROM aa_acreditacion WHERE alumno = ? AND materia = ? AND institucion_id = ? LIMIT 1", [$alumno, $materia, $instId])->results();
				if (!empty($acre)) {
					$db->query("UPDATE aa_acreditacion SET final=? WHERE id = ? AND institucion_id = ?", [$finalVal, $acre[0]->id, $instId]);
				} else {
					$db->insert('aa_acreditacion', ['alumno' => $alumno, 'materia' => $materia, 'final' => $finalVal, 'institucion_id' => $instId]);
				}
			}
		}
	}

	if ($col == "fecha" && $id > 0) {
		$db->query("UPDATE aa_acreditacion SET fecha=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}
   
	if ($col == "final" && $id > 0) {
		$db->query("UPDATE aa_acreditacion SET final=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}

	if ($col == "libro" && $id > 0) {
		$db->query("UPDATE aa_acreditacion SET libro=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}

	if ($col == "folio" && $id > 0) {
		$db->query("UPDATE aa_acreditacion SET folio=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}

	if ($col == "institucion" && $id > 0) {
		$db->query("UPDATE aa_acreditacion SET institucion=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}

	if ($col == "condicion") {
		$db->query("UPDATE aa_acreditacion SET condicion=? WHERE id = ? AND institucion_id = ?", [$value, $id, $instId]);
	}


?>