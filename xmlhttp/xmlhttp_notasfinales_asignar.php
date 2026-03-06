<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$newdata = Input::get('newdata');
$id = (int) Input::get('id');
$col = Input::get('col');
$instId = getInstitucionId();
if ($instId === 0) { die('Sin permisos.'); }



if ($col == 'escrito') {

	$db->query("UPDATE aa_notas_finales SET escrito = ? WHERE id = ? AND institucion_id = ?", [$newdata, $id, $instId]);
}


if ($col == 'oral') {

	$db->query("UPDATE aa_notas_finales SET oral = ? WHERE id = ? AND institucion_id = ?", [$newdata, $id, $instId]);
}


if ($col == 'final') {

	$db->query("UPDATE aa_notas_finales SET final = $newdata WHERE id = $id");
}


if ($col == 'libro') {

	$db->query("UPDATE aa_notas_finales SET libro = ? WHERE id = ? AND institucion_id = ?", [$newdata, $id, $instId]);
}


if ($col == 'folio') {

	$db->query("UPDATE aa_notas_finales SET folio = ? WHERE id = ? AND institucion_id = ?", [$newdata, $id, $instId]);
}



?>

