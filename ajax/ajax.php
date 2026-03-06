<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

if (Input::exists()) {  
    $control = Input::get('control');

    // OBTENER TODAS LAS CARRRERAS
    if($control == "get_carreras") {
        $instId = getInstitucionIdForRead();
        $query = $db->query("SELECT * FROM aa_carreras WHERE institucion_id = ?", [$instId])->results();
        header('Content-Type: application/json');
        echo json_encode($query, JSON_UNESCAPED_UNICODE);

    }

    // OBTENER TODOS LOS AÑOS DE UNA CARRERA
    if ($control == "get_anios") {
        $carreraId = Input::get('carreraId');
        $instId = getInstitucionIdForRead();
        $query = $db->query("SELECT DISTINCT anio FROM aa_materias WHERE carrera = ? AND institucion_id = ?", [$carreraId, $instId])->results();
        header('Content-Type: application/json');
        echo json_encode($query, JSON_UNESCAPED_UNICODE);
    }

    // OBTENER LAS MATERIAS DE UNA CARRERA Y UN AÑO DETERMINADO
    if ($control == "get_materias") {
        $carreraId = Input::get('carreraId');
        $anio = Input::get('anio');
        $instId = getInstitucionIdForRead();
        $query = $db->query("SELECT id, materia FROM aa_materias WHERE carrera = ? AND anio = ? AND institucion_id = ? ORDER BY orden ASC", [$carreraId, $anio, $instId])->results();
        header('Content-Type: application/json');
        echo json_encode($query, JSON_UNESCAPED_UNICODE);
    }

    // ASIGNAR MATERIAS AL PROFESOR
    if ($control == "asignar_materias") {
        $data = Input::get('data');
        $profesor = Input::get('id');
        $json = str_replace('&quot;', '"', $data);
        $decoded = json_decode($json);   
        
        $materias_asignadas = array(); // Declara un array vacío.

        foreach ($decoded as $key) {
            
            
            $materia = $key->id;
            $instId = getInstitucionId();
            if ($instId === 0) continue; // Demo: no insertar
            //Obtengo el nombre de la materia
            $nombre_materia = $db->query("SELECT aa_materias.materia FROM aa_materias WHERE aa_materias.id = ? AND institucion_id = ?", [$materia, $instId])->results();
            if (empty($nombre_materia)) continue;
            $nombre_materia = $nombre_materia[0]->materia;

            //ver si existe una materia que tenga asignado un profesor
            $existe = $db->query("SELECT materia FROM aa_profesor_materia WHERE materia = ? AND institucion_id = ?", [$materia, $instId])->results();
            //contar cuantos registros trae
            $cuantos = count($existe);
            //si trae 0 registros, insertar
            if($cuantos == 0){
                $fields=array(
                'materia'=>$materia, 
                'profesor'=>$profesor,
                'institucion_id'=>$instId);
                $db->insert('aa_profesor_materia',$fields);
            }else{
                $materias_asignadas[] = $nombre_materia; // Agrega un elemento al array.
                
            }
        
        }
        $response_data = json_encode($materias_asignadas);
        echo $response_data;
        

    }
    
  





}//end if Input::exists()
?>