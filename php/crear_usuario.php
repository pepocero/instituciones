<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

include($abs_us_root.$us_url_root.'users/join.php');

// TODO EL SISTEMA DE LOGICA ESTA EN EL ARCHIVO users/join.php
// LA PARTE VISUAL ESTÁ EN users/views/_join.php
?>

