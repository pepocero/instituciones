<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
if (!securePage($_SERVER['PHP_SELF'])){die();}

header('Content-Type: application/json; charset=utf-8');
$idMateria = (int) Input::get('id');
$anoLectivo = trim((string) Input::get('ano_lectivo'));

if ($idMateria <= 0) {
    echo json_encode([], JSON_UNESCAPED_UNICODE);
    exit;
}

$instId = getInstitucionIdForRead();
// Titulares: profesores asignados en aa_profesor_materia
$titulares = $db->query("
    SELECT pm.id, pm.profesor AS id_profesor, pm.fecha_asignacion,
           CONCAT(p.apellido, ', ', p.nombre) AS profesor_nombre,
           pm.fecha_asignacion AS periodo_desde,
           NULL AS periodo_hasta,
           'Titular' AS rol
    FROM aa_profesor_materia pm
    INNER JOIN aa_profesores p ON pm.profesor = p.id AND p.institucion_id = ?
    WHERE pm.materia = ? AND pm.institucion_id = ?
    ORDER BY (pm.fecha_asignacion IS NULL) ASC, pm.fecha_asignacion DESC
", [$instId, $idMateria, $instId])->results();

// Sustitutos: de aa_sustitucion_profesor (filtrar por ano_lectivo si se indica)
$paramsSust = [$idMateria, $instId];
$whereSust = "sp.materia = ? AND sp.institucion_id = ?";
if ($anoLectivo !== '') {
    $whereSust .= " AND sp.ano_lectivo = ?";
    $paramsSust[] = $anoLectivo;
}
$sustitutos = $db->query("
    SELECT sp.id, sp.profesor_sustituto AS id_profesor, sp.profesor_titular AS id_titular_reemplazado,
           CONCAT(ps.apellido, ', ', ps.nombre) AS profesor_nombre,
           CONCAT(pt.apellido, ', ', pt.nombre) AS titular_nombre,
           sp.fecha_desde AS periodo_desde,
           sp.fecha_hasta AS periodo_hasta,
           'Sustituto' AS rol
    FROM aa_sustitucion_profesor sp
    INNER JOIN aa_profesores ps ON sp.profesor_sustituto = ps.id AND ps.institucion_id = ?
    INNER JOIN aa_profesores pt ON sp.profesor_titular = pt.id AND pt.institucion_id = ?
    WHERE $whereSust
    ORDER BY sp.fecha_desde DESC
", array_merge([$instId, $instId], $paramsSust))->results();

$salida = [];
foreach ($titulares as $t) {
    $periodo = $t->fecha_asignacion ? date('m/Y', strtotime($t->fecha_asignacion)) : '—';
    $profesorNombre = html_entity_decode((string)($t->profesor_nombre ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $salida[] = [
        'id' => $t->id,
        'id_profesor' => $t->id_profesor,
        'id_titular_reemplazado' => null,
        'profesor' => $profesorNombre,
        'titular_reemplazado' => null,
        'rol' => 'Titular',
        'periodo' => $periodo,
        'periodo_desde' => $t->periodo_desde,
        'periodo_hasta' => $t->periodo_hasta,
    ];
}
foreach ($sustitutos as $s) {
    $desde = $s->periodo_desde ? date('d/m/Y', strtotime($s->periodo_desde)) : '—';
    $hasta = $s->periodo_hasta ? date('d/m/Y', strtotime($s->periodo_hasta)) : 'Vigente';
    $periodo = $desde . ' a ' . $hasta;
    $profesorNombre = html_entity_decode((string)($s->profesor_nombre ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $titularNombre = html_entity_decode((string)($s->titular_nombre ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $salida[] = [
        'id' => 's' . $s->id,
        'id_profesor' => $s->id_profesor,
        'id_titular_reemplazado' => $s->id_titular_reemplazado,
        'profesor' => $profesorNombre,
        'titular_reemplazado' => $titularNombre,
        'rol' => 'Sustituto',
        'periodo' => $periodo,
        'periodo_desde' => $s->periodo_desde,
        'periodo_hasta' => $s->periodo_hasta,
    ];
}

echo json_encode($salida, JSON_UNESCAPED_UNICODE);
