<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

.condiciones-notas-page {
  font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
}
.condiciones-notas-page .card-condiciones {
  background: linear-gradient(135deg, #fef7ed 0%, #ffedd5 50%, #fed7aa 100%);
  border: 1px solid rgba(120, 53, 15, 0.12);
  box-shadow: 0 4px 16px rgba(120, 53, 15, 0.06), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.75rem;
  overflow: hidden;
}
.condiciones-notas-page .card-condiciones .card-header {
  background: linear-gradient(to right, rgba(120, 53, 15, 0.15), rgba(146, 64, 14, 0.08));
  border-bottom: 1px solid rgba(120, 53, 15, 0.2);
  font-weight: 600;
  color: #78350f;
  padding: 1rem 1.5rem;
  font-size: 1.1rem;
}
.condiciones-notas-page .card-condiciones .card-body {
  padding: 1.5rem;
}
.condiciones-notas-page .alert-info-custom {
  background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
  border: 1px solid rgba(120, 53, 15, 0.2);
  color: #78350f;
  border-radius: 0.5rem;
}
.condiciones-notas-page #tabulatorCond {
  background: #fff;
  border: 1px solid rgba(120, 53, 15, 0.15);
  border-radius: 0.5rem;
  overflow: hidden;
}
</style>

<div class="condiciones-notas-page">
<div class="container mb-4">
  <div class="text-center mb-4">
    <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(1.5rem, 3.5vw, 2.5rem); color: #78350f; letter-spacing: 0.02em;">NOTAS DE CADA CONDICIÓN</h1>
    <p class="lead text-muted">Configure el valor límite con que se promocionan las diferentes materias</p>
  </div>

  <div class="alert alert-info-custom mb-4 text-center" role="alert">
    <i class="fas fa-lightbulb"></i> &nbsp;&nbsp;&nbsp; Aquí puede cambiar el valor límite con que se promocionan las diferentes materias. Las celdas de las notas son editables.
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card card-condiciones">
        <div class="card-header">Condiciones y notas</div>
        <div class="card-body">
          <div id="tabulatorCond"></div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>


<script src="../js/pages/condiciones_notas.js"></script>
