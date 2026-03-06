<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

?>
<script>

$( document ).ready(function() {
    $('#myModal').modal('toggle')
});


</script>

<div id="myModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false"> <!-- PREVIENE QUE SE CIERRE EL MODAL AL HACER CLIC FUERA -->
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">ERROR</h5>
        
      </div>
      <div class="modal-body bg-danger">
        <p class="text-white">Seleccione un alumno</p>
      </div>
      <div class="modal-footer">
        
        <a href="../php/buscar_alumno.php" class="btn btn-primary">Cerrar </a>
        
      </div>
    </div>
  </div>
</div>



<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>