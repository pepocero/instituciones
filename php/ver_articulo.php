<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$id = Input::get('id');
$instId = getInstitucionIdForRead();

$articulo = $db->query("SELECT * FROM aa_blog WHERE id = ? AND institucion_id = ?", [$id, $instId])->results();

foreach ($articulo as $value) {
	$titulo = $value->titulo;
	$contenido = $value->contenido;
	}

$tituloDec = html_entity_decode($titulo);
$contenidoDec = html_entity_decode($contenido);



?>


<aca>
<div class="container col d-flex justify-content-center">
  <p style="font-family: 'Anton', sans-serif; font-size: 3vw;"> <?php echo $tituloDec; ?> </p>
</div>

<div class="text-center">
  <p> <?php echo $contenidoDec; ?> </p>
</div>









<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>



<!-- ----------------------------------------------------------------------------------------------------------------------------------

                                                                 SCRIPTS
---------------------------------------------------------------------------------------------------------------------------------- -->
	