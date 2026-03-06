<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
.buscar-alumno-card {
  background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #eff6ff 100%);
  border: 1px solid rgba(29, 78, 216, 0.12);
  box-shadow: 0 4px 20px rgba(29, 78, 216, 0.06), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.75rem;
  overflow: hidden;
}
.buscar-alumno-stats {
  background: linear-gradient(to right, rgba(29, 78, 216, 0.12), rgba(29, 78, 216, 0.06));
  border-bottom: 1px solid rgba(29, 78, 216, 0.15);
  color: #1e40af;
  font-size: 1.25rem;
  font-weight: 600;
  padding: 1.25rem;
  text-align: center;
  min-height: 4.5rem;
  display: flex;
  align-items: center;
  justify-content: center;
}
.buscar-alumno-table-wrap {
  padding: 1rem;
  background: #fff;
}
.buscar-alumno-btn-wrap {
  padding: 1rem 1.25rem;
  border-top: 1px solid rgba(29, 78, 216, 0.1);
  background: rgba(29, 78, 216, 0.02);
}
</style>
<link rel="stylesheet" type="text/css" href="../css/custom.css">

<div class="container py-4">
  <div class="text-center mb-4">
    <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(1.5rem, 3.5vw, 2.5rem); color: #1d4ed8; letter-spacing: 0.02em;">VER FICHA DE UN ALUMNO</h1>
    <p class="text-muted mb-0">Seleccione un alumno de la tabla para ver su ficha de legajo</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card buscar-alumno-card">
        <div id="select-stats" class="buscar-alumno-stats">Seleccione un alumno de la tabla</div>
        <div class="buscar-alumno-table-wrap">
          <div id="example-table"></div>
        </div>
        <div class="buscar-alumno-btn-wrap text-center">
          <button type="button" class="btn btn-primary px-5 fw-bold" id="boton">VER FICHA</button>
        </div>
      </div>
    </div>
  </div>
</div>

<form method="POST" action="ficha_legajo.php" id="formStudent">
  <input type="text" id="id" name="id" hidden="true" value="">
</form> 



<!--FOOTER-->
 <?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>


<script src="../js/pages/buscar_alumno.js"></script> 