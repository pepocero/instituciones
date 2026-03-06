<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


	$col = htmlspecialchars(Input::get('col'));
	$id = htmlspecialchars(Input::get('id'));
	$value = htmlspecialchars(Input::get('value'));

//TABLA EQUIVALENCIAS
if ($col == "nota") {
    $db->query("UPDATE aa_equivalencias SET nota='$value' WHERE id = $id");
}

 if ($col == "institucion") {
     $db->query("UPDATE aa_equivalencias SET institucion='$value' WHERE id = $id");
}

if ($col == "fecha_aprobacion") {
    $db->query("UPDATE aa_equivalencias SET fecha_aprobacion='$value' WHERE id = $id");
}

if ($col == "libro") {
    $db->query("UPDATE aa_equivalencias SET libro='$value' WHERE id = $id");
}

if ($col == "folio") {
    $db->query("UPDATE aa_equivalencias SET folio='$value' WHERE id = $id");
}




?>
