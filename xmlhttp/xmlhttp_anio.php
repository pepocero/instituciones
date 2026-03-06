<?php
$template_override = 'ajax';
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$carrera = Input::get('q');
$instId = getInstitucionIdForRead();
$aniosDb = $db->query("SELECT DISTINCT anio FROM aa_materias WHERE carrera = ? AND institucion_id = ? ORDER BY anio", [$carrera, $instId])->results();
$aniosExistentes = array();
foreach ($aniosDb as $r) { $aniosExistentes[(int)$r->anio] = true; }
$aniosBase = array(1, 2, 3, 4, 5, 6);
$anios = array_unique(array_merge($aniosBase, array_keys($aniosExistentes)));
sort($anios, SORT_NUMERIC);
?>
<aca><select class="form-select" id="materiasAnios" name="materiasAnios">
  <option value="0" selected>Año</option>
  <?php foreach ($anios as $a): ?>
  <option value="<?= (int)$a ?>"><?= (int)$a ?></option>
  <?php endforeach; ?>
</select>