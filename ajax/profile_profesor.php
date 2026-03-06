<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$idMat= Input::get('idmat');
$idProf = Input::get('idProf');
$control = Input::get('control');
$id = Input::get('id');

if($control=="ProfeMat"){
$instId = getInstitucionIdForRead();

$titulares = $db->query("SELECT pm.id AS idProfMat, m.id AS idMat, m.materia, c.carrera, pm.fecha_asignacion, NULL AS fecha_hasta, 'Titular' AS condicion_rol
FROM aa_profesor_materia pm
INNER JOIN aa_materias m ON pm.materia = m.id AND m.institucion_id = ?
INNER JOIN aa_carreras c ON m.carrera = c.id AND c.institucion_id = ?
WHERE pm.profesor = ? AND pm.institucion_id = ?
ORDER BY (pm.fecha_asignacion IS NULL) ASC, pm.fecha_asignacion DESC, c.id ASC, m.orden ASC", [$instId, $instId, $idProf, $instId])->results();

$sustitutos = $db->query("SELECT NULL AS idProfMat, m.id AS idMat, m.materia, c.carrera, sp.fecha_desde AS fecha_asignacion, sp.fecha_hasta, 'Sustituto' AS condicion_rol
FROM aa_sustitucion_profesor sp
INNER JOIN aa_materias m ON sp.materia = m.id AND m.institucion_id = ?
INNER JOIN aa_carreras c ON sp.carrera = c.id AND c.institucion_id = ?
WHERE sp.profesor_sustituto = ? AND sp.institucion_id = ?
ORDER BY sp.fecha_desde DESC, c.id ASC, m.orden ASC", [$instId, $instId, $idProf, $instId])->results();

$data = array_merge($titulares, $sustitutos);
usort($data, function($a, $b) {
    $fa = !empty($a->fecha_asignacion) ? $a->fecha_asignacion : '0000-00-00';
    $fb = !empty($b->fecha_asignacion) ? $b->fecha_asignacion : '0000-00-00';
    $cmp = strcmp($fb, $fa);
    if ($cmp !== 0) return $cmp;
    return strcmp($a->carrera ?? '', $b->carrera ?? '');
});

$jsonData = json_encode($data);
echo $jsonData;

}

if($control=="alumnoMateria"){
    $instId = getInstitucionIdForRead();
    $data = $db->query("SELECT CONCAT(aa_alumnos.nombre, ' ', aa_alumnos.apellido) AS nombre_completo, aa_alumnos.id, aa_alumnos.dni
    FROM aa_alumnos, aa_cuatrimestres
    WHERE aa_cuatrimestres.materia = ? AND aa_cuatrimestres.docente = ? AND aa_cuatrimestres.alumno = aa_alumnos.id 
    AND aa_cuatrimestres.institucion_id = ? AND aa_alumnos.institucion_id = ?
    ORDER BY nombre_completo ASC", [$idMat, $idProf, $instId, $instId])->results();

$jsonData = json_encode($data);
echo $jsonData;
}

if($control == 't_cuat') {
    $instId = getInstitucionIdForRead();
    $cuatrimestres = $db->query("SELECT aa_cuatrimestres.id, aa_carreras.carrera, aa_materias.materia, aa_condiciones.condicion, aa_materias.anio, aa_cuatrimestres.division, CONCAT(aa_profesores.apellido, ', ',aa_profesores.nombre) AS profesor, aa_cuatrimestres.fecha, aa_cuatrimestres.fechacuat1, aa_cuatrimestres.cuat1, aa_cuatrimestres.fechacuat2, aa_cuatrimestres.cuat2, aa_cuatrimestres.fecharecup, aa_cuatrimestres.recup, aa_cuatrimestres.sinfinal 
    FROM aa_cuatrimestres, aa_carreras, aa_materias, aa_profesores, aa_condiciones 
    WHERE aa_cuatrimestres.alumno = ? AND aa_cuatrimestres.materia = aa_materias.id AND aa_cuatrimestres.carrera = aa_carreras.id AND aa_cuatrimestres.docente = aa_profesores.id AND aa_cuatrimestres.condicion = aa_condiciones.id AND aa_materias.id = ?
    AND aa_cuatrimestres.institucion_id = ? AND aa_carreras.institucion_id = ? AND aa_materias.institucion_id = ? AND aa_profesores.institucion_id = ? AND aa_condiciones.institucion_id = ?
    ORDER BY aa_carreras.carrera ASC, aa_materias.anio ASC, aa_materias.orden ASC", [$id, $idMat, $instId, $instId, $instId, $instId, $instId])->results();

    //Recorrer el array de cuatrimestres
    foreach($cuatrimestres as $c){
        if($c->fecha == null){
            $fecha = '';
        } else {
            $fecha = $c->fecha;
        }

        if($c->fechacuat1 == null){
            $fechacuat1 = '';
        } else {
            $fechacuat1 = $c->fechacuat1;
        }
        
        if($c->fechacuat2 == null){
            $fechacuat2 = '';
        } else {
            $fechacuat2 = $c->fechacuat2;
        }
        
        if($c->fecharecup == null){
            $fecharecup = '';
        } else {
            $fecharecup = $c->fecharecup;
        }

        //Guardar los datos en el array
        $datosCuat[] = array(
            "id" => $c->id,
            "carrera" => $c->carrera,
            "materia" => $c->materia,
            "condicion" => $c->condicion,
            "anio" => $c->anio,
            "division" => $c->division,
            "profesor" => $c->profesor,
            "fecha" => $fecha,
            "fechacuat1" => $fechacuat1,
            "cuat1" => $c->cuat1,
            "fechacuat2" => $fechacuat2,
            "cuat2" => $c->cuat2,
            "fecharecup" => $fecharecup,
            "recup" => $c->recup,
            "sinfinal" => $c->sinfinal
        );
    }
    echo json_encode($datosCuat, JSON_UNESCAPED_UNICODE);
}


?>