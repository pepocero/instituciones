<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
.cert-analitico-card {
  background: linear-gradient(135deg, #fefce8 0%, #fef9c3 50%, #fef08a 100%);
  border: 1px solid rgba(161, 98, 7, 0.2);
  box-shadow: 0 4px 20px rgba(161, 98, 7, 0.08), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.75rem;
  overflow: hidden;
}
.cert-analitico-card .cert-header {
  background: linear-gradient(to right, rgba(161, 98, 7, 0.15), rgba(161, 98, 7, 0.06));
  border-bottom: 1px solid rgba(161, 98, 7, 0.2);
  padding: 1rem 1.5rem;
  font-weight: 600;
  color: #854d0e;
  font-size: 1rem;
}
.cert-analitico-card .cert-body {
  padding: 1.25rem;
  background: #fff;
}
.cert-analitico-table-wrap {
  margin-bottom: 1.5rem;
}
.cert-analitico-carreras-wrap {
  padding: 1rem 0;
  min-height: 4rem;
}
.cert-analitico-carreras-wrap .form-select {
  max-width: 320px;
  border-color: rgba(161, 98, 7, 0.25);
}
.cert-analitico-carreras-wrap .form-select:focus {
  border-color: rgba(161, 98, 7, 0.5);
  box-shadow: 0 0 0 3px rgba(161, 98, 7, 0.1);
}
</style>
<link rel="stylesheet" type="text/css" href="../css/custom.css">

<div class="container py-4 d-print-none">
  <div class="text-center mb-4">
    <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(1.5rem, 3.5vw, 2.5rem); color: #854d0e; letter-spacing: 0.02em;">CERTIFICADO ANALÍTICO</h1>
    <p class="text-muted mb-0">Seleccione un alumno que haya aprobado al menos un final (nota ≥ 4)</p>
  </div>

  <div class="row justify-content-center mb-3">
    <div class="col-lg-10">
      <div class="alert alert-warning mb-0 rounded" role="alert">
        <i class="fas fa-exclamation-triangle mr-2"></i>
        Para poder emitir un certificado analítico el alumno debe haber rendido por lo menos un final, y su nota final debe ser igual o mayor que 4.
      </div>
    </div>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card cert-analitico-card">
        <div class="cert-header">
          <i class="fas fa-graduation-cap mr-2"></i>Alumnos con finales aprobados
        </div>
        <div class="cert-body">
          <div class="cert-analitico-table-wrap">
            <div id="tablaAlumnos"></div>
          </div>
          <div class="cert-analitico-carreras-wrap" id="carreras">
            <p class="text-muted small mb-0">Seleccione un alumno de la tabla para elegir la carrera</p>
          </div>
          <div id="txtHint"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<form id="enviar" method="POST" action="../xmlhttp/xmlhttp_certificados_analitico.php">
  <input type="text" name="id" id="id" hidden>
  <input type="text" name="carrera" id="carrera" hidden>
</form>


<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>

<script src="../js/pages/certificados_analitico.js"></script>