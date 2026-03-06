<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
.buscar-profesor-card {
  background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%);
  border: 1px solid rgba(22, 163, 74, 0.12);
  box-shadow: 0 4px 20px rgba(22, 163, 74, 0.06), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.75rem;
  overflow: hidden;
}
.buscar-profesor-stats {
  background: linear-gradient(to right, rgba(22, 163, 74, 0.15), rgba(34, 197, 94, 0.08));
  border-bottom: 1px solid rgba(22, 163, 74, 0.2);
  color: #166534;
  font-size: 1.25rem;
  font-weight: 600;
  padding: 1.25rem;
  text-align: center;
  min-height: 4.5rem;
  display: flex;
  align-items: center;
  justify-content: center;
}
.buscar-profesor-table-wrap {
  padding: 1rem;
  background: #fff;
}
.buscar-profesor-btn-wrap {
  padding: 1rem 1.25rem;
  border-top: 1px solid rgba(22, 163, 74, 0.1);
  background: rgba(22, 163, 74, 0.02);
}
.buscar-profesor-btn-wrap #boton {
  background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
  border: none;
  border-radius: 0.5rem;
  font-weight: 600;
  padding: 0.65rem 2rem;
  box-shadow: 0 2px 8px rgba(22, 163, 74, 0.3);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.buscar-profesor-btn-wrap #boton:hover {
  background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
  box-shadow: 0 4px 12px rgba(22, 163, 74, 0.35);
  transform: translateY(-1px);
}
</style>

<div class="container py-4">
  <div class="text-center mb-4">
    <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(1.5rem, 3.5vw, 2.5rem); color: #166534; letter-spacing: 0.02em;">BUSCAR PROFESOR</h1>
    <p class="text-muted mb-0">Seleccione un profesor de la tabla para ver su ficha de legajo</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card buscar-profesor-card">
        <div id="select-stats" class="buscar-profesor-stats">Seleccione un profesor de la tabla</div>
        <div class="buscar-profesor-table-wrap">
          <div id="example-table"></div>
        </div>
        <div class="buscar-profesor-btn-wrap text-center">
          <button type="button" class="btn btn-primary px-5 fw-bold" id="boton">VER LEGAJO</button>
        </div>
      </div>
    </div>
  </div>
</div>

<form method="POST" action="ficha_profesor.php" id="formProfesor">
  <input type="text" id="id" name="id" hidden="true" value="">
</form>

<!--FOOTER-->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>

<!-- add script source -->

<script src="../js/pages/buscar_profesor.js"></script>



