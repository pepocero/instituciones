<?php
// ---------------- A J A X --------------------------------------------------
//Al usar este template en el data del javascript no trae todo el codigo html
//$template_override = 'ajax'; //ESTO HACE USAR OTRO TEMPLATE PARA ESTA HOJA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

if(Input::exists()){

    $id = Input::get('id');
    $control = Input::get('control');

    if($control == 't_cuat') {

        /* Profesor: igual lógica que ACREDITACION (aa_sustitucion_profesor + aa_profesor_materia).
           1) Sustitución VIGENTE (fecha_hasta IS NULL): por ciclo (sp.ano_lectivo = cu.ano_lectivo) o por fechas si cu sin ano_lectivo
           2) docente asignado en cuatrimestre (si > 1)
           3) aa_profesor_materia (titular)
           Si se finaliza la sustitución (fecha_hasta se setea), se vuelve al titular.
        */
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');

        $instId = getInstitucionIdForRead();
        $cuatrimestres = $db->query("SELECT 
    aa_cuatrimestres.id,
    aa_carreras.carrera,
    aa_materias.materia,
    aa_condiciones.condicion,
    aa_materias.anio,
    aa_cuatrimestres.division,
    COALESCE(
         (SELECT sp.profesor_sustituto FROM aa_sustitucion_profesor sp
         WHERE sp.materia = aa_cuatrimestres.materia AND sp.carrera = aa_cuatrimestres.carrera AND sp.institucion_id = ?
         AND (sp.division IS NULL OR sp.division = COALESCE(TRIM(aa_cuatrimestres.division), ''))
         AND sp.fecha_hasta IS NULL
         AND (
            (aa_cuatrimestres.ano_lectivo IS NOT NULL AND TRIM(aa_cuatrimestres.ano_lectivo) != '' AND sp.ano_lectivo = aa_cuatrimestres.ano_lectivo)
            OR ((aa_cuatrimestres.ano_lectivo IS NULL OR TRIM(COALESCE(aa_cuatrimestres.ano_lectivo,'')) = '') AND CURDATE() >= sp.fecha_desde)
         )
         ORDER BY sp.fecha_desde DESC LIMIT 1),
        CASE WHEN aa_cuatrimestres.docente IS NOT NULL AND aa_cuatrimestres.docente > 1 THEN aa_cuatrimestres.docente ELSE NULL END,
         (SELECT pm.profesor FROM aa_profesor_materia pm 
         WHERE pm.materia = aa_cuatrimestres.materia AND pm.institucion_id = ?
         ORDER BY (pm.profesor = COALESCE(NULLIF(aa_cuatrimestres.docente, 0), 0)) DESC, 
                  (pm.fecha_asignacion IS NULL) ASC, pm.fecha_asignacion DESC 
         LIMIT 1)
    ) AS id_profesor,
    COALESCE(
        (SELECT CONCAT(COALESCE(p.apellido, 'Profesor no asignado'), ', ', COALESCE(p.nombre, ''))
         FROM aa_profesores p
         WHERE p.id = COALESCE(
             (SELECT sp2.profesor_sustituto FROM aa_sustitucion_profesor sp2
             WHERE sp2.materia = aa_cuatrimestres.materia AND sp2.carrera = aa_cuatrimestres.carrera AND sp2.institucion_id = ?
             AND (sp2.division IS NULL OR sp2.division = COALESCE(TRIM(aa_cuatrimestres.division), ''))
             AND sp2.fecha_hasta IS NULL
             AND (
                (aa_cuatrimestres.ano_lectivo IS NOT NULL AND TRIM(aa_cuatrimestres.ano_lectivo) != '' AND sp2.ano_lectivo = aa_cuatrimestres.ano_lectivo)
                OR ((aa_cuatrimestres.ano_lectivo IS NULL OR TRIM(COALESCE(aa_cuatrimestres.ano_lectivo,'')) = '') AND CURDATE() >= sp2.fecha_desde)
             )
             ORDER BY sp2.fecha_desde DESC LIMIT 1),
            CASE WHEN aa_cuatrimestres.docente IS NOT NULL AND aa_cuatrimestres.docente > 1 THEN aa_cuatrimestres.docente ELSE NULL END,
            (SELECT pm2.profesor FROM aa_profesor_materia pm2 WHERE pm2.materia = aa_cuatrimestres.materia AND pm2.institucion_id = ? ORDER BY (pm2.profesor = COALESCE(NULLIF(aa_cuatrimestres.docente, 0), 0)) DESC, (pm2.fecha_asignacion IS NULL) ASC, pm2.fecha_asignacion DESC LIMIT 1)
         )),
        'Profesor no asignado'
    ) AS profesor,
    aa_cuatrimestres.fecha,
    aa_cuatrimestres.fechacuat1,
    aa_cuatrimestres.cuat1,
    aa_cuatrimestres.fechacuat2,
    aa_cuatrimestres.cuat2,
    aa_cuatrimestres.fecharecup,
    aa_cuatrimestres.recup,
    aa_cuatrimestres.sinfinal,
    aa_cuatrimestres.ano_lectivo
FROM 
    aa_cuatrimestres
INNER JOIN aa_materias ON aa_cuatrimestres.materia = aa_materias.id
INNER JOIN aa_carreras ON aa_cuatrimestres.carrera = aa_carreras.id
INNER JOIN aa_condiciones ON aa_cuatrimestres.condicion = aa_condiciones.id
WHERE 
    aa_cuatrimestres.alumno = ?
    AND aa_cuatrimestres.institucion_id = ? AND aa_materias.institucion_id = ? AND aa_carreras.institucion_id = ? AND aa_condiciones.institucion_id = ?
ORDER BY 
    aa_carreras.carrera ASC, 
    aa_materias.anio ASC, 
    aa_materias.orden ASC;", [$instId, $instId, $instId, $instId, $id, $instId, $instId, $instId, $instId])->results();

        //Recorrer el array de cuatrimestres
        /*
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
        */
        echo json_encode($cuatrimestres, JSON_UNESCAPED_UNICODE);
        
        /*
        $cuatrimestres = $db->query("SELECT
        cu.*,
        m.materia AS Materia,
        m.anio AS Anio,
        COALESCE(CONCAT(p.nombre, ' ', p.apellido), 'No asignado') AS Profesor,
        ca.carrera AS Carrera,
        con.condicion AS Condicion
        FROM aa_cuatrimestres cu
        LEFT JOIN aa_profesor_materia pm ON cu.materia = pm.materia
        LEFT JOIN aa_profesores p ON pm.profesor = p.id
        INNER JOIN aa_materias m ON cu.materia = m.id
        INNER JOIN aa_carreras ca ON cu.carrera = ca.id
        INNER JOIN aa_condiciones con ON cu.condicion = con.id
        WHERE cu.alumno = ?", [$id])->results();

        echo json_encode($cuatrimestres, JSON_UNESCAPED_UNICODE);
        */

    }

    if($control == 't_acre') {
        $instId = getInstitucionIdForRead();
        /* Profesor: de la cursada (cuatrimestre) con lógica histórica por ano_lectivo. */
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
        INNER JOIN (
            SELECT c.* FROM aa_cuatrimestres c
            INNER JOIN (SELECT alumno, materia, carrera, MAX(id) AS mid FROM aa_cuatrimestres WHERE institucion_id = ? GROUP BY alumno, materia, carrera) c2
            ON c.alumno=c2.alumno AND c.materia=c2.materia AND c.carrera=c2.carrera AND c.id=c2.mid
            WHERE c.institucion_id = ?
        ) cu ON cu.alumno = aa_acreditacion.alumno AND cu.materia = aa_acreditacion.materia AND cu.carrera = aa_carreras.id
        INNER JOIN aa_condiciones ON cu.condicion = aa_condiciones.id AND aa_condiciones.institucion_id = ?
        WHERE aa_acreditacion.alumno = ? AND aa_acreditacion.institucion_id = ?
        ORDER BY aa_carreras.carrera ASC, aa_materias.anio ASC, aa_materias.orden ASC", [$instId, $instId, $instId, $instId, $instId, $instId, $instId, $instId, $id])->results();

        echo json_encode($acre, JSON_UNESCAPED_UNICODE);
    }

    if($control == 't_equi') {
        $instId = getInstitucionIdForRead();
        $equi = $db->query("SELECT aa_equivalencias.id, aa_carreras.carrera, aa_materias.materia, aa_materias.anio, aa_equivalencias.institucion, aa_equivalencias.fecha_aprobacion, aa_equivalencias.libro, aa_equivalencias.folio, aa_equivalencias.nota
        FROM aa_materias, aa_carreras, aa_equivalencias
        WHERE aa_equivalencias.alumno = ? AND aa_equivalencias.materia = aa_materias.id AND aa_materias.carrera = aa_carreras.id 
        AND aa_equivalencias.institucion_id = ? AND aa_materias.institucion_id = ? AND aa_carreras.institucion_id = ?
        ORDER BY aa_carreras.carrera ASC, aa_materias.anio ASC, aa_materias.materia ASC", [$id, $instId, $instId, $instId])->results();
        //Recorrer el array de equivalencias
        foreach($equi as $e){
            if($e->fecha_aprobacion == null){
                $fecha_aprobacion = '';
            } else {
                $fecha_aprobacion = $e->fecha_aprobacion;
            }
            //Guardar los datos en el array
            $datosEqui[] = array(
                "id" => $e->id,
                "carrera" => $e->carrera,
                "materia" => $e->materia,
                "anio" => $e->anio,
                "institucion" => $e->institucion,
                "fecha_aprobacion" => $fecha_aprobacion,
                "libro" => $e->libro,
                "folio" => $e->folio,
                "nota" => $e->nota
            );
        }
        echo json_encode($datosEqui, JSON_UNESCAPED_UNICODE);
    }


    if($control == 'tablaFinales'){
        $instId = getInstitucionIdForRead();
        $materiasFinal = $db->query("SELECT aa_materias.materia, aa_cuatrimestres.condicion, aa_cuatrimestres.cuat1, aa_cuatrimestres.cuat2, aa_cuatrimestres.recup, aa_condiciones.condicion AS condi, aa_condiciones.nota
                             FROM aa_materias, aa_cuatrimestres, aa_condiciones
                             WHERE aa_cuatrimestres.alumno = ? AND aa_cuatrimestres.materia = aa_materias.id AND aa_cuatrimestres.condicion = aa_condiciones.id
                             AND aa_cuatrimestres.institucion_id = ? AND aa_materias.institucion_id = ? AND aa_condiciones.institucion_id = ?", [$id, $instId, $instId, $instId])->results();
    
    echo json_encode($materiasFinal, JSON_UNESCAPED_UNICODE);
    }

    if($control == 'tablaDelete'){
        $instId = getInstitucionIdForRead();
        $apuntado = $db->query("SELECT aa_cuatrimestres.id AS idcuat, aa_cuatrimestres.materia AS idmat, aa_materias.materia AS materia, aa_carreras.carrera
        FROM aa_cuatrimestres, aa_materias, aa_carreras
        WHERE aa_cuatrimestres.alumno = ? AND aa_cuatrimestres.materia = aa_materias.id AND aa_materias.carrera = aa_carreras.id
        AND aa_cuatrimestres.institucion_id = ? AND aa_materias.institucion_id = ? AND aa_carreras.institucion_id = ?", [$id, $instId, $instId, $instId])->results();

    echo json_encode($apuntado, JSON_UNESCAPED_UNICODE);
    }

}//Fin del input exists 

?>