<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
if (!securePage($_SERVER['PHP_SELF'])){die();}

$rawInput = file_get_contents("php://input");
$datos = json_decode($rawInput, true);
if ($datos && isset($datos['id'])) {
    $instId = getInstitucionId();
    if ($instId === 0) { die('Sin permisos.'); }
    $id = $datos['id'];
    $params = array(
        $datos['nombre'] ?? '',
        $datos['apellido'] ?? '',
        $datos['dni'] ?? '',
        $datos['cuil'] ?? '',
        $datos['telefono'] ?? '',
        $datos['celular'] ?? '',
        $datos['fecha_nac'] ?? '',
        $datos['direccion'] ?? '',
        $datos['c_nacimiento'] ?? '',
        $datos['cp'] ?? '',
        $datos['c_residencia'] ?? '',
        $datos['email'] ?? '',
        $datos['sexo'] ?? '',
        $id,
        $instId
    );
    $db->query("UPDATE aa_profesores SET nombre=?, apellido=?, dni=?, cuil=?, telefono=?, celular=?, fecha_nac=?, direccion=?, c_nacimiento=?, cp=?, c_residencia=?, email=?, sexo=? WHERE id = ? AND institucion_id = ?", $params);
}
?>