<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

header("Content-Type: text/html;charset=utf-8");

if(isset($_POST)) {
	$instId = getInstitucionId();
	if ($instId === 0) { die('Sin permisos.'); }
	$id = Input::get('idA');
	$Nombre = Input::get('nombre');
	$Apellido = Input::get('apellido');
	$DNI = Input::get('dni');
	$Fecha_Nac = Input::get('fecha_nac');
	$Telefono_contacto = Input::get('telefono_contacto');
	$Vinculo = Input::get('vinculo');
	$Telefono = Input::get('telefono');
	$Direccion = Input::get('direccion');
	$CP = Input::get('cp');
	$Email = Input::get('email');
	$Sexo = Input::get('sexo');
	$Regular = Input::get('regular');
	$c_nacimiento = Input::get('input_nac');
	$c_residencia = Input::get('input_resid');
	
}



$db->query("UPDATE aa_alumnos SET nombre=? WHERE id=? AND institucion_id=?", [$Nombre, $id, $instId]);
$db->query("UPDATE aa_alumnos SET apellido=? WHERE id=? AND institucion_id=?", [$Apellido, $id, $instId]);
$db->query("UPDATE aa_alumnos SET dni=? WHERE id=? AND institucion_id=?", [$DNI, $id, $instId]);
$db->query("UPDATE aa_alumnos SET fecha_nac=? WHERE id=? AND institucion_id=?", [$Fecha_Nac, $id, $instId]);
$db->query("UPDATE aa_alumnos SET telefono_contacto=? WHERE id=? AND institucion_id=?", [$Telefono_contacto, $id, $instId]);
$db->query("UPDATE aa_alumnos SET vinculo=? WHERE id=? AND institucion_id=?", [$Vinculo, $id, $instId]);
$db->query("UPDATE aa_alumnos SET c_nacimiento=? WHERE id=? AND institucion_id=?", [$c_nacimiento, $id, $instId]);
$db->query("UPDATE aa_alumnos SET telefono=? WHERE id=? AND institucion_id=?", [$Telefono, $id, $instId]);
$db->query("UPDATE aa_alumnos SET direccion=? WHERE id=? AND institucion_id=?", [$Direccion, $id, $instId]);
$db->query("UPDATE aa_alumnos SET cp=? WHERE id=? AND institucion_id=?", [$CP, $id, $instId]);
$db->query("UPDATE aa_alumnos SET c_residencia=? WHERE id=? AND institucion_id=?", [$c_residencia, $id, $instId]);
$db->query("UPDATE aa_alumnos SET email=? WHERE id=? AND institucion_id=?", [$Email, $id, $instId]);
$db->query("UPDATE aa_alumnos SET sexo=? WHERE id=? AND institucion_id=?", [$Sexo, $id, $instId]);
$db->query("UPDATE aa_alumnos SET regular=? WHERE id=? AND institucion_id=?", [$Regular, $id, $instId]);

// Guardar Datos Extras
$ids_campos_validos = $db->query("SELECT id FROM aa_campos_extras WHERE institucion_id = ?", [$instId])->results();
$ids_validos = array_map(function($r) { return (int)$r->id; }, $ids_campos_validos);

foreach ($_POST as $key => $valor) {
    if (strpos($key, 'extra_') === 0) {
        $campo_id = (int) substr($key, 6);
        if (!in_array($campo_id, $ids_validos)) continue;
        $contenido = trim(htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8'));

        $existe = $db->query("SELECT id FROM aa_extras_alumnos WHERE alumno = ? AND campo = ? AND institucion_id = ?", [$id, $campo_id, $instId])->results();

        if ($contenido !== '') {
            if (!empty($existe)) {
                $db->query("UPDATE aa_extras_alumnos SET contenido = ? WHERE alumno = ? AND campo = ? AND institucion_id = ?", [$contenido, $id, $campo_id, $instId]);
            } else {
                $db->insert('aa_extras_alumnos', ['alumno' => $id, 'campo' => $campo_id, 'contenido' => $contenido, 'institucion_id' => $instId]);
            }
        } else {
            if (!empty($existe)) {
                $db->query("DELETE FROM aa_extras_alumnos WHERE alumno = ? AND campo = ? AND institucion_id = ?", [$id, $campo_id, $instId]);
            }
        }
    }
}

// VOLVER

Redirect::to('../php/ficha_legajo.php?id='.$id);




?>


<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>