<?php
ob_start();
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
if (!securePage($_SERVER['PHP_SELF'])){die();}
ob_end_clean();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => 0, 'msg' => 'Método no permitido.']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!isset($data['alumnos']) || !is_array($data['alumnos'])) {
    echo json_encode(['ok' => 0, 'msg' => 'Datos inválidos.']);
    exit;
}

$inscribirMaterias = !empty($data['inscribirMaterias']) && !empty($data['carrera']) && !empty($data['anio']) && !empty($data['materias']) && is_array($data['materias']);
$fechaInscripcion = $inscribirMaterias ? trim((string)($data['fechaInscripcion'] ?? '')) : '';
$carreraInsc = $inscribirMaterias ? (int)$data['carrera'] : 0;
$anioInsc = $inscribirMaterias ? trim((string)$data['anio']) : '';
$materiasInsc = $inscribirMaterias ? array_map('intval', array_filter($data['materias'], function($m) { return $m > 0; })) : [];

if ($inscribirMaterias && (empty($fechaInscripcion) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fechaInscripcion) || $carreraInsc <= 0 || $anioInsc === '' || empty($materiasInsc))) {
    $inscribirMaterias = false;
    $materiasInsc = [];
}

$instId = getInstitucionId();
if ($instId === 0) { echo json_encode(['ok' => 0, 'msg' => 'Sin permisos.']); exit; }
$alumnos = $db->query("SELECT dni FROM aa_alumnos WHERE institucion_id = ?", [$instId])->results();
$dnis = [];
foreach ($alumnos as $a) {
    $dnis[$a->dni] = true;
}

$importados = 0;
$duplicados = 0;
$errores = 0;
$inscripcionesRealizadas = 0;
$detalleErrores = [];
$detalleDuplicados = [];

foreach ($data['alumnos'] as $idx => $row) {
    $numFila = $idx + 1;
    $nombre = trim((string)($row['nombre'] ?? ''));
    $apellido = trim((string)($row['apellido'] ?? ''));
    $dni = trim((string)($row['dni'] ?? ''));
    $fecha_nac = trim((string)($row['fecha_nac'] ?? ''));
    $telefono_contacto = trim((string)($row['telefono_contacto'] ?? ''));
    $vinculo = trim((string)($row['vinculo'] ?? ''));
    $c_nacimiento = trim((string)($row['input_nac'] ?? ''));
    $telefono = trim((string)($row['telefono'] ?? ''));
    $direccion = trim((string)($row['direccion'] ?? ''));
    $cp = trim((string)($row['cp'] ?? ''));
    $c_residencia = trim((string)($row['input_resid'] ?? ''));
    $email = trim((string)($row['email'] ?? ''));
    $sexo = normalizeSexo(trim((string)($row['sexo'] ?? '')));
    $regular = isset($row['regular']) ? (int)$row['regular'] : 1;

    if ($nombre === '' || $apellido === '' || $dni === '') {
        $errores++;
        $falta = [];
        if ($apellido === '') $falta[] = 'Apellido';
        if ($nombre === '') $falta[] = 'Nombre';
        if ($dni === '') $falta[] = 'DNI';
        $detalleErrores[] = 'Fila ' . $numFila . ' (' . $apellido . ' ' . $nombre . ', DNI: ' . $dni . '): Faltan datos obligatorios (' . implode(', ', $falta) . ')';
        continue;
    }

    if (isset($dnis[$dni])) {
        $duplicados++;
        $detalleDuplicados[] = 'Fila ' . $numFila . ': ' . $apellido . ' ' . $nombre . ' (DNI ' . $dni . ') ya existe';
        continue;
    }

    $def = 'No asignado';
    $fechaMin = '1970-01-01';
    $fechaValida = ($fecha_nac !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha_nac)) ? $fecha_nac : $fechaMin;
    $fields = [
        'nombre' => $nombre,
        'apellido' => $apellido,
        'dni' => $dni,
        'institucion_id' => $instId,
        'fecha_nac' => $fechaValida,
        'telefono_contacto' => ($telefono_contacto !== '') ? $telefono_contacto : $def,
        'vinculo' => ($vinculo !== '') ? $vinculo : $def,
        'c_nacimiento' => ($c_nacimiento !== '') ? $c_nacimiento : $def,
        'telefono' => ($telefono !== '') ? $telefono : $def,
        'direccion' => ($direccion !== '') ? $direccion : $def,
        'cp' => ($cp !== '') ? $cp : $def,
        'c_residencia' => ($c_residencia !== '') ? $c_residencia : $def,
        'email' => ($email !== '') ? $email : $def,
        'sexo' => $sexo,
        'regular' => $regular
    ];

    if ($db->insert('aa_alumnos', $fields)) {
        $importados++;
        $dnis[$dni] = true;
        $idAlumno = $db->lastId();
        if ($inscribirMaterias && $idAlumno > 0 && $carreraInsc > 0 && !empty($materiasInsc)) {
            foreach ($materiasInsc as $idMateria) {
                if ($idMateria <= 0) continue;
                $existe = $db->query("SELECT id FROM aa_cuatrimestres WHERE alumno = ? AND materia = ? AND carrera = ? AND institucion_id = ? LIMIT 1", [$idAlumno, $idMateria, $carreraInsc, $instId])->results();
                if (!empty($existe)) continue;
                $anoLectivo = (preg_match('/^(\d{4})-\d{2}-\d{2}$/', $fechaInscripcion, $m)) ? $m[1] : date('Y');
                $fieldsCuat = ['fecha' => $fechaInscripcion, 'alumno' => $idAlumno, 'materia' => $idMateria, 'carrera' => $carreraInsc, 'ano_lectivo' => $anoLectivo, 'institucion_id' => $instId];
                $fieldsEqui = ['alumno' => $idAlumno, 'materia' => $idMateria, 'institucion_id' => $instId];
                $fieldsAcr = ['alumno' => $idAlumno, 'materia' => $idMateria, 'institucion_id' => $instId];
                if ($db->insert('aa_cuatrimestres', $fieldsCuat)) {
                    $db->insert('aa_equivalencias', $fieldsEqui);
                    $db->insert('aa_acreditacion', $fieldsAcr);
                    $inscripcionesRealizadas++;
                }
            }
        }
    } else {
        $errores++;
        $dbError = method_exists($db, 'errorString') ? $db->errorString() : '';
        $detalleErrores[] = 'Fila ' . $numFila . ': ' . $apellido . ' ' . $nombre . ' (DNI ' . $dni . ') - Error al insertar' . ($dbError ? ': ' . $dbError : '');
    }
}

$resp = [
    'ok' => 1,
    'importados' => $importados,
    'duplicados' => $duplicados,
    'errores' => $errores,
    'detalleErrores' => $detalleErrores,
    'detalleDuplicados' => $detalleDuplicados
];
if ($inscribirMaterias) {
    $resp['inscripcionesRealizadas'] = $inscripcionesRealizadas;
}
echo json_encode($resp, JSON_UNESCAPED_UNICODE);
exit;

function normalizeSexo($v) {
    $v = trim($v);
    if ($v === '') return 'M';
    $u = strtoupper(substr($v, 0, 1));
    if ($u === 'M' || $u === 'H' || stripos($v, 'masc') !== false || stripos($v, 'hombre') !== false) return 'M';
    if ($u === 'F' || stripos($v, 'fem') !== false || stripos($v, 'mujer') !== false) return 'F';
    if ($u === 'O' || stripos($v, 'otro') !== false) return 'O';
    return 'M';
}
