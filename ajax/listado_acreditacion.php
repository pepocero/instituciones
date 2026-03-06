<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
if (!securePage($_SERVER['PHP_SELF'])){die();}

header('Content-Type: application/json; charset=utf-8');

$carrera = (int) Input::get('carrera');
$materia = (int) Input::get('materia');
$ciclo = trim((string) Input::get('ciclo'));

if ($carrera <= 0 || $materia <= 0 || $ciclo === '') {
    echo json_encode([], JSON_UNESCAPED_UNICODE);
    exit;
}

$instId = getInstitucionIdForRead();
/* Acreditaciones filtradas por materia, carrera, ciclo. Misma lógica de profesor que ficha_legajo t_acre. */
$acre = $db->query("SELECT 
    aa_acreditacion.id,
    aa_materias.materia,
    aa_materias.anio,
    aa_carreras.carrera,
    aa_acreditacion.fecha,
    aa_acreditacion.libro,
    aa_acreditacion.folio,
    aa_acreditacion.final,
    aa_acreditacion.institucion,
    aa_condiciones.condicion,
    cu.ano_lectivo,
    CONCAT(aa_alumnos.apellido, ', ', aa_alumnos.nombre) AS alumno,
    COALESCE(
        (SELECT sp.profesor_sustituto FROM aa_sustitucion_profesor sp
         WHERE sp.materia = cu.materia AND sp.carrera = cu.carrera AND sp.institucion_id = ?
         AND (sp.division IS NULL OR sp.division = COALESCE(TRIM(cu.division), ''))
         AND sp.fecha_hasta IS NULL
         AND (
            (cu.ano_lectivo IS NOT NULL AND TRIM(cu.ano_lectivo) != '' AND sp.ano_lectivo = cu.ano_lectivo)
            OR ((cu.ano_lectivo IS NULL OR TRIM(COALESCE(cu.ano_lectivo,'')) = '') AND CURDATE() >= sp.fecha_desde)
         )
         ORDER BY sp.fecha_desde DESC LIMIT 1),
        CASE WHEN cu.docente IS NOT NULL AND cu.docente > 1 THEN cu.docente ELSE NULL END,
        (SELECT pm.profesor FROM aa_profesor_materia pm 
         WHERE pm.materia = cu.materia AND pm.institucion_id = ? 
         ORDER BY (pm.profesor = COALESCE(NULLIF(cu.docente, 0), 0)) DESC, (pm.fecha_asignacion IS NULL) ASC, pm.fecha_asignacion DESC LIMIT 1)
    ) AS id_profesor,
    COALESCE(
        (SELECT CONCAT(COALESCE(p.apellido, 'Profesor no asignado'), ', ', COALESCE(p.nombre, ''))
         FROM aa_profesores p
         WHERE p.id = COALESCE(
            (SELECT sp2.profesor_sustituto FROM aa_sustitucion_profesor sp2
             WHERE sp2.materia = cu.materia AND sp2.carrera = cu.carrera AND sp2.institucion_id = ?
             AND (sp2.division IS NULL OR sp2.division = COALESCE(TRIM(cu.division), ''))
             AND sp2.fecha_hasta IS NULL
             AND (
                (cu.ano_lectivo IS NOT NULL AND TRIM(cu.ano_lectivo) != '' AND sp2.ano_lectivo = cu.ano_lectivo)
                OR ((cu.ano_lectivo IS NULL OR TRIM(COALESCE(cu.ano_lectivo,'')) = '') AND CURDATE() >= sp2.fecha_desde)
             )
             ORDER BY sp2.fecha_desde DESC LIMIT 1),
            CASE WHEN cu.docente IS NOT NULL AND cu.docente > 1 THEN cu.docente ELSE NULL END,
            (SELECT pm2.profesor FROM aa_profesor_materia pm2 WHERE pm2.materia = cu.materia AND pm2.institucion_id = ? ORDER BY (pm2.profesor = COALESCE(NULLIF(cu.docente, 0), 0)) DESC, (pm2.fecha_asignacion IS NULL) ASC, pm2.fecha_asignacion DESC LIMIT 1)
         )),
        'Profesor no asignado'
    ) AS profesor
FROM aa_acreditacion
INNER JOIN aa_materias ON aa_acreditacion.materia = aa_materias.id AND aa_materias.institucion_id = ?
INNER JOIN aa_carreras ON aa_materias.carrera = aa_carreras.id AND aa_carreras.institucion_id = ?
INNER JOIN aa_alumnos ON aa_acreditacion.alumno = aa_alumnos.id AND aa_alumnos.institucion_id = ?
INNER JOIN (
    SELECT c.* FROM aa_cuatrimestres c
    INNER JOIN (SELECT alumno, materia, carrera, MAX(id) AS mid FROM aa_cuatrimestres 
                WHERE materia = ? AND carrera = ? AND ano_lectivo = ? AND institucion_id = ?
                GROUP BY alumno, materia, carrera) c2
    ON c.alumno=c2.alumno AND c.materia=c2.materia AND c.carrera=c2.carrera AND c.id=c2.mid
    WHERE c.institucion_id = ?
) cu ON cu.alumno = aa_acreditacion.alumno AND cu.materia = aa_acreditacion.materia AND cu.carrera = aa_carreras.id
INNER JOIN aa_condiciones ON cu.condicion = aa_condiciones.id AND aa_condiciones.institucion_id = ?
WHERE aa_acreditacion.materia = ? AND aa_materias.carrera = ? AND aa_acreditacion.institucion_id = ?
ORDER BY aa_alumnos.apellido ASC, aa_alumnos.nombre ASC", [$instId, $instId, $instId, $instId, $instId, $instId, $instId, $materia, $carrera, $ciclo, $instId, $instId, $instId, $materia, $carrera, $instId])->results();

$camposTexto = ['alumno', 'profesor', 'carrera', 'materia', 'condicion', 'institucion'];
foreach ($acre as $r) {
    foreach ($camposTexto as $f) {
        if (isset($r->$f) && is_string($r->$f)) {
            $r->$f = html_entity_decode($r->$f, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
    }
}

echo json_encode($acre, JSON_UNESCAPED_UNICODE);
