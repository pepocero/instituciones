<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
if (!securePage($_SERVER['PHP_SELF'])){die();}

$q = trim(Input::get('q'));
$profesores = [];
$instId = getInstitucionIdForRead();

if ($q !== '') {
    $search = '%' . $q . '%';
    $profesores = $db->query(
        "SELECT id, apellido, nombre, dni, CONCAT(apellido, ', ', nombre) AS nameProfesor 
         FROM aa_profesores 
         WHERE id != 1 AND institucion_id = ?
         AND (apellido LIKE ? OR nombre LIKE ? OR dni LIKE ?)
         ORDER BY apellido ASC, nombre ASC",
        [$instId, $search, $search, $search]
    )->results();
} else {
    $profesores = $db->query(
        "SELECT id, apellido, nombre, dni, CONCAT(apellido, ', ', nombre) AS nameProfesor 
         FROM aa_profesores 
         WHERE id != 1 AND institucion_id = ?
         ORDER BY apellido ASC, nombre ASC",
        [$instId]
    )->results();
}

foreach ($profesores as &$p) {
    $p->apellido = html_entity_decode((string)($p->apellido ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $p->nombre = html_entity_decode((string)($p->nombre ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $p->nameProfesor = html_entity_decode((string)($p->nameProfesor ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
}
unset($p);

header('Content-Type: application/json; charset=utf-8');
echo json_encode($profesores, JSON_UNESCAPED_UNICODE);
