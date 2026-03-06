<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
if (!securePage($_SERVER['PHP_SELF'])){die();}

header('Content-Type: application/json; charset=utf-8');

$carreraId = (int) Input::get('carreraId');
if ($carreraId <= 0) {
    echo json_encode([], JSON_UNESCAPED_UNICODE);
    exit;
}

$instId = getInstitucionIdForRead();
$aniosDb = $db->query("SELECT DISTINCT anio FROM aa_materias WHERE carrera = ? AND institucion_id = ? ORDER BY anio", [$carreraId, $instId])->results();
$aniosExistentes = [];
foreach ($aniosDb as $r) { $aniosExistentes[(int)$r->anio] = true; }
$aniosBase = [1, 2, 3, 4, 5, 6];
$anios = array_unique(array_merge($aniosBase, array_keys($aniosExistentes)));
sort($anios, SORT_NUMERIC);

$result = array_map(function($a) { return ['anio' => $a]; }, $anios);
echo json_encode($result, JSON_UNESCAPED_UNICODE);
