<?php
//No hay que ponerle los require porque sino en el data del javascript trae todo el codigo html. De esta forma se obtiene el echo del php solamente
//$template_override = 'ajax'; //ESTO HACE USAR OTRO TEMPLATE PARA ESTA HOJA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


    $instId = getInstitucionIdForRead();
    $alumno = $db->query("SELECT aa_alumnos.id, aa_alumnos.nombre, aa_alumnos.apellido, aa_alumnos.dni, aa_alumnos.fecha_nac, aa_alumnos.telefono_contacto, aa_alumnos.telefono, aa_alumnos.direccion, aa_alumnos.imagen, aa_alumnos.cp, aa_alumnos.email, aa_alumnos.sexo, aa_alumnos.regular
                      FROM aa_alumnos 
                      WHERE aa_alumnos.institucion_id = ?
                      ORDER BY aa_alumnos.nombre ASC, aa_alumnos.apellido ASC
                      ", [$instId])->results();
    
    //Recorrer el array de alumnos
    foreach($alumno as $a){
        //si la imagen no existe
        if (file_exists($a->imagen)) {
            $imagen = $a->imagen;
        } else {
            $imagen = "../images/user.png";
        }
        //Guardar los datos en el array
        $datos[] = array(
            "id" => $a->id,
            "nombre" => $a->nombre,
            "apellido" => $a->apellido,
            "dni" => $a->dni,
            "fecha_nac" => $a->fecha_nac,
            "telefono_contacto" => $a->telefono_contacto,
            "telefono" => $a->telefono,
            "direccion" => $a->direccion,            
            "imagen" => $imagen,
            "cp" => $a->cp,
            "email" => $a->email,
            "sexo" => $a->sexo,
            "regular" => $a->regular
        );
    } 

echo json_encode($datos, JSON_UNESCAPED_UNICODE);

?>