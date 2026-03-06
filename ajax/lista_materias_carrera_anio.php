<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
if (!securePage($_SERVER['PHP_SELF'])){die();}

$carrera = (int) Input::get('carrera');
$anio = Input::get('anio');

if ($carrera <= 0 || !preg_match('/^\d+$/', (string)$anio)) {
    echo json_encode([], JSON_UNESCAPED_UNICODE);
    exit;
}

$materias = $db->query("SELECT id, materia FROM aa_materias WHERE carrera = ? AND anio = ? ORDER BY orden ASC, materia ASC", [$carrera, $anio])->results();
header('Content-Type: application/json; charset=utf-8');
echo json_encode($materias, JSON_UNESCAPED_UNICODE);
