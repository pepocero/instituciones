<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


if(isset($_POST)) {
    $campo = htmlspecialchars(Input::get('campo'));
    $id_alumno = htmlspecialchars(Input::get('id_alumno'));
    $control = htmlspecialchars(Input::get('control'));
    $idextras = htmlspecialchars(Input::get('idextras'));
    $contenido = htmlspecialchars(Input::get('contenido'));
    $boton = htmlspecialchars(Input::get('boton'));

    $campo = strtr($campo, " ", "_");
    $campo = strtolower($campo);
}
echo "<br>";
echo "<br>";
echo "Campo: ".$campo."<br>";
echo "Id Alumno: ".$id_alumno."<br>";
echo "Control: ".$control."<br>";
echo "IdExtras: ".$idextras."<br>";
echo "Contenido: ".$contenido."<br>";
echo "Boton: ".$boton."<br>";



if($control == "add"){
    $instId = getInstitucionId();
    if ($instId === 0) { die('Sin permisos.'); }
    $fields=array(
        'alumno'=>$id_alumno, 
        'campo'=>$campo, 
        'contenido'=>$contenido,
        'institucion_id'=>$instId
        ); //column_name=>entry
    
    $db->insert('aa_extras_alumnos',$fields);
    // VOLVER
    Redirect::to('../php/alumno_extras.php?id='.$id_alumno);
}

if($control == "add_extra"){
    $instId = getInstitucionId();
    if ($instId === 0) { die('Sin permisos.'); }
    $fields=array(
        'campo'=>$campo,
        'institucion_id'=>$instId
        );
    
    $db->insert('aa_campos_extras',$fields);
    // VOLVER
    Redirect::to('../php/datos_extras.php');
}

if($control == "update"){
   $instId = getInstitucionId();
   if ($instId === 0) { die('Sin permisos.'); }
   $db->query("UPDATE aa_extras_alumnos SET contenido = ? WHERE id = ? AND institucion_id = ?", [$contenido, $idextras, $instId]);
   // VOLVER
    Redirect::to('../php/alumno_extras.php?id='.$id_alumno);
}

if($control == "edit"){

    $db->query("UPDATE aa_campos_extras SET campo = '$campo' WHERE id = $idextras");
    // VOLVER
     Redirect::to('../php/datos_extras.php');
 }


if($control == "delete"){
    $instId = getInstitucionId();
    if ($instId === 0) { die('Sin permisos.'); }
    $db->query("DELETE FROM aa_campos_extras WHERE id = ? AND institucion_id = ?", [$idextras, $instId]);
    // VOLVER
    Redirect::to('../php/datos_extras.php');

}

?>