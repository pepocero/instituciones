<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
if (!securePage($_SERVER['PHP_SELF'])){die();}

header('Content-Type: application/json; charset=utf-8');
$idMateria = (int) Input::get('materia');

$ciclos = [];
$anosUnicos = [];

if ($idMateria > 0) {
    $instId = getInstitucionIdForRead();
    // De aa_cuatrimestres (si existe columna ano_lectivo)
    try {
        $rows = $db->query("
            SELECT DISTINCT ano_lectivo
            FROM aa_cuatrimestres
            WHERE materia = ? AND ano_lectivo IS NOT NULL AND TRIM(ano_lectivo) != '' AND institucion_id = ?
        ", [$idMateria, $instId])->results();
        foreach ($rows as $r) {
            $anosUnicos[$r->ano_lectivo] = true;
        }
    } catch (Exception $e) {}

    // De aa_sustitucion_profesor (sustituciones tienen ano_lectivo)
    try {
        $rows = $db->query("
            SELECT DISTINCT ano_lectivo
            FROM aa_sustitucion_profesor
            WHERE materia = ? AND ano_lectivo IS NOT NULL AND TRIM(ano_lectivo) != '' AND institucion_id = ?
        ", [$idMateria, $instId])->results();
        foreach ($rows as $r) {
            $anosUnicos[$r->ano_lectivo] = true;
        }
    } catch (Exception $e) {}

    // Ordenar años descendente (más recientes primero)
    $anos = array_keys($anosUnicos);

    // Si no hay datos, ofrecer años recientes como opción
    if (empty($anos)) {
        $anoActual = (int) date('Y');
        for ($i = 0; $i <= 5; $i++) {
            $anos[] = (string) ($anoActual - $i);
        }
    } else {
        usort($anos, function($a, $b) {
            return strcmp($b, $a);
        });
    }

    foreach ($anos as $ano) {
        $ciclos[] = ['ano_lectivo' => $ano];
    }
}

echo json_encode($ciclos, JSON_UNESCAPED_UNICODE);
