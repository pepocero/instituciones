<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$hoy = date("Y-m-d");
//echo $hoy;


?>
<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">

<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
</style>

<div class="container col d-flex justify-content-center">
  <p style="font-family: 'Anton', sans-serif; font-size: 3vw;"> Publicar un artículo </p>
</div>






<div class="container col d-flex justify-content-center">
	<form method="POST" action="../xmlhttp/xmlhttp_subir_articulo.php">
		<input type="date" name="fecha" id="fecha" value="<?php echo $hoy ?>" class="form-control">
		<input type="text" name="titulo" id="titulo" class="form-control" placeholder="Título" required> 
  		<textarea id="summernote" name="editordata" class="form-control"></textarea>

  		<div style="height: 1rem;"></div>
  		<button type="submit" class="btn btn-primary col">Submit</button>
		
	</form>


</div>










<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->
<!--                                                        S C R I P T S                                                               -->
<!-- ---------------------------------------------------------------------------------------------------------------------------------- --> 
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>


<script type="text/javascript">


$(document).ready(function() {
  $('#summernote').summernote({
        placeholder: 'Publicar un nuevo artículo',
        tabsize: 2,
        height: 500,
        focus: true,
        toolbar: [
    // [groupName, [list of button]]
    ['style', ['bold', 'italic', 'underline', 'clear']],
    ['font', ['strikethrough', 'superscript', 'subscript']],
    ['fontsize', ['fontsize']],
    ['color', ['color']],
    ['para', ['ul', 'ol', 'paragraph']],
    ['height', ['height']]
  ],

  callbacks: {
              onImageUpload: function (data) {
              data.pop();
                }
              }
      });
});



</script>

<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>