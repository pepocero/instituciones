<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
if (!securePage($_SERVER['PHP_SELF'])){die();}

$control = Input::get('control');

if ($control == 'listar') {
    $instId = getInstitucionIdForRead();
    $sustituciones = $db->query("SELECT 
        sp.id, sp.materia, sp.carrera, sp.ano_lectivo, sp.division,
        sp.profesor_titular, sp.profesor_sustituto,
        sp.fecha_desde, sp.fecha_hasta, sp.observaciones,
        m.materia AS materia_nombre, c.carrera AS carrera_nombre,
        CONCAT(pt.apellido, ', ', pt.nombre) AS titular_nombre,
        CONCAT(ps.apellido, ', ', ps.nombre) AS sustituto_nombre,
        CASE WHEN sp.fecha_hasta IS NULL THEN 1 ELSE 0 END AS vigente
        FROM aa_sustitucion_profesor sp
        INNER JOIN aa_materias m ON sp.materia = m.id AND m.institucion_id = ?
        INNER JOIN aa_carreras c ON sp.carrera = c.id AND c.institucion_id = ?
        INNER JOIN aa_profesores pt ON sp.profesor_titular = pt.id AND pt.institucion_id = ?
        INNER JOIN aa_profesores ps ON sp.profesor_sustituto = ps.id AND ps.institucion_id = ?
        WHERE sp.institucion_id = ?
        ORDER BY sp.fecha_desde DESC, sp.id DESC", [$instId, $instId, $instId, $instId, $instId])->results();
    foreach ($sustituciones as &$s) {
        $s->titular_nombre = html_entity_decode((string)($s->titular_nombre ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $s->sustituto_nombre = html_entity_decode((string)($s->sustituto_nombre ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $s->materia_nombre = html_entity_decode((string)($s->materia_nombre ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $s->carrera_nombre = html_entity_decode((string)($s->carrera_nombre ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $s->observaciones = html_entity_decode((string)($s->observaciones ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
    unset($s);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($sustituciones, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($control == 'guardar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $materia = (int) Input::get('materia');
    $carrera = (int) Input::get('carrera');
    $ano_lectivo = trim(Input::get('ano_lectivo'));
    $division = trim(Input::get('division'));
    $profesor_titular = (int) Input::get('profesor_titular');
    $profesor_sustituto = (int) Input::get('profesor_sustituto');
    $fecha_desde = Input::get('fecha_desde');
    $fecha_hasta = trim(Input::get('fecha_hasta'));
    $observaciones = trim(Input::get('observaciones'));

    $instId = getInstitucionId();
    if ($instId === 0) { echo json_encode(['ok' => 0, 'msg' => 'Sin permisos.']); exit; }
    if ($materia > 0 && $carrera > 0 && $profesor_titular > 0 && $profesor_sustituto > 0 && $profesor_titular != $profesor_sustituto && !empty($fecha_desde)) {
        $fields = [
            'materia' => $materia,
            'carrera' => $carrera,
            'institucion_id' => $instId,
            'ano_lectivo' => $ano_lectivo !== '' ? $ano_lectivo : null,
            'division' => $division !== '' ? strtolower($division) : null,
            'profesor_titular' => $profesor_titular,
            'profesor_sustituto' => $profesor_sustituto,
            'fecha_desde' => $fecha_desde,
            'fecha_hasta' => ($fecha_hasta !== '' && $fecha_hasta !== '0000-00-00') ? $fecha_hasta : null,
            'observaciones' => $observaciones !== '' ? $observaciones : null
        ];
        if ($db->insert('aa_sustitucion_profesor', $fields)) {
            echo json_encode(['ok' => 1, 'msg' => 'Sustitución registrada.']);
        } else {
            echo json_encode(['ok' => 0, 'msg' => 'Error al guardar.']);
        }
    } else {
        echo json_encode(['ok' => 0, 'msg' => 'Datos incompletos o inválidos.']);
    }
    exit;
}

if ($control == 'finalizar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) Input::get('id');
    $fecha_hasta = Input::get('fecha_hasta');
    $instId = getInstitucionId();
    if ($id > 0 && !empty($fecha_hasta) && $instId > 0) {
        $db->query("UPDATE aa_sustitucion_profesor SET fecha_hasta = ? WHERE id = ? AND institucion_id = ?", [$fecha_hasta, $id, $instId]);
        if (true) {
            echo json_encode(['ok' => 1, 'msg' => 'Sustitución finalizada.']);
        } else {
            echo json_encode(['ok' => 0, 'msg' => 'Error al actualizar o sin permisos.']);
        }
    } else {
        echo json_encode(['ok' => 0, 'msg' => 'Datos inválidos.']);
    }
    exit;
}

if ($control == 'eliminar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) Input::get('id');
    $instId = getInstitucionId();
    if ($id > 0 && $instId > 0) {
        $db->query("DELETE FROM aa_sustitucion_profesor WHERE id = ? AND institucion_id = ?", [$id, $instId]);
        echo json_encode(['ok' => 1, 'msg' => 'Sustitución eliminada.']);
    } else {
        echo json_encode(['ok' => 0, 'msg' => 'ID inválido.']);
    }
    exit;
}

if ($control == 'editar_obs' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) Input::get('id');
    $observaciones = trim(Input::get('observaciones'));
    $instId = getInstitucionId();
    if ($id > 0 && $instId > 0) {
        $obsVal = $observaciones !== '' ? $observaciones : null;
        $db->query("UPDATE aa_sustitucion_profesor SET observaciones = ? WHERE id = ? AND institucion_id = ?", [$obsVal, $id, $instId]);
        if (true) {
            echo json_encode(['ok' => 1, 'msg' => 'Observaciones actualizadas.']);
        } else {
            echo json_encode(['ok' => 0, 'msg' => 'Error al actualizar o sin permisos.']);
        }
    } else {
        echo json_encode(['ok' => 0, 'msg' => 'ID inválido.']);
    }
    exit;
}
