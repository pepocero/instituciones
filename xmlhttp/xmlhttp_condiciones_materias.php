<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$condicion = Input::get('cond');
$data = Input::get('data');




$json = str_replace('&quot;', '"', $data);
$object = json_decode($json);

$instId = getInstitucionId();
if ($instId === 0) { die('Sin permisos.'); }
foreach ($object as $key) {

			$idMateria = (int) $key->id;
			$db->query("UPDATE aa_materias SET condicion = ? WHERE id = ? AND institucion_id = ?", [$condicion, $idMateria, $instId]);
		}






?>


<!--FOOTER-->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>