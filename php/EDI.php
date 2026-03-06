<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
/* Menú contextual - fondo sólido */
.tabulator-menu {
  background: #fff !important;
}
.tabulator-menu .tabulator-menu-item {
  background: #fff !important;
}
.tabulator-menu .tabulator-menu-item:not(.tabulator-menu-item-disabled):hover {
  background: #f0f0f0 !important;
}
</style>


<div class="container col d-flex justify-content-center">
  <p style="font-family: 'Anton', sans-serif; font-size: 3vw;"> Asignar materias de espacio institucional</p>
</div>

<div class="container col d-flex justify-content-center">
<div class="alert alert-warning" role="alert">
  <i class="fas fa-lightbulb"></i> &nbsp;&nbsp;&nbsp; Para editar el nombre de una materia, haga <b>clic derecho</b> sobre ella y elija <b>Editar Nombre de materia</b> en el menú contextual de Acciones.
</div>
</div>

<div class="container col d-flex justify-content-center">
<div id="tabuTable"></div>
</div>





<!-- ------------------------------------------------------------ Modal ----------------------------------------------------------------------->

<div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Nombre de Materia</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <input type="text" name="cname" id="cname" placeholder="Ingrese el nuevo nombre" class="form-control text-center col">


      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-danger" id="btnModal">Guardar</button>
      </div>
    </div>
  </div>
</div>



<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>

<link rel="stylesheet" type="text/css" href="../css/tabulator/celeste.css">

<script src="../js/pages/edi.js"></script>