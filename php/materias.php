<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}
$instId = getInstitucionIdForRead();

?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

.materias-promocion-page {
  font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
}
.materias-promocion-page .card-promocion {
  background: linear-gradient(135deg, #fef7ed 0%, #ffedd5 50%, #fed7aa 100%);
  border: 1px solid rgba(120, 53, 15, 0.12);
  box-shadow: 0 4px 16px rgba(120, 53, 15, 0.06), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.75rem;
  overflow: hidden;
}
.materias-promocion-page .card-promocion .card-header {
  background: linear-gradient(to right, rgba(120, 53, 15, 0.15), rgba(146, 64, 14, 0.08));
  border-bottom: 1px solid rgba(120, 53, 15, 0.2);
  font-weight: 600;
  color: #78350f;
  padding: 1rem 1.5rem;
  font-size: 1.1rem;
}
.materias-promocion-page .card-promocion .card-body {
  padding: 1.5rem;
}
.materias-promocion-page .card-promocion .form-label {
  font-weight: 500;
  color: #78350f;
  font-size: 0.9rem;
}
.materias-promocion-page .card-promocion .form-select {
  background-color: #fff;
  border-color: rgba(120, 53, 15, 0.25);
  border-radius: 0.5rem;
}
.materias-promocion-page .card-promocion .form-select:focus {
  border-color: rgba(120, 53, 15, 0.5);
  box-shadow: 0 0 0 3px rgba(120, 53, 15, 0.12);
}
.materias-promocion-page .card-promocion .form-select:disabled {
  background-color: #fff7ed;
  color: #9a3412;
}
.materias-promocion-page #boton {
  background: linear-gradient(135deg, #c2410c 0%, #9a3412 100%);
  border: none;
  border-radius: 0.5rem;
  font-weight: 600;
  padding: 0.65rem 1.5rem;
  box-shadow: 0 2px 8px rgba(120, 53, 15, 0.3);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.materias-promocion-page #boton:hover:not(:disabled) {
  background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
  box-shadow: 0 4px 12px rgba(120, 53, 15, 0.35);
  transform: translateY(-1px);
}
.materias-promocion-page #boton:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
.materias-promocion-page .alert-info-custom {
  background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
  border: 1px solid rgba(120, 53, 15, 0.2);
  color: #78350f;
  border-radius: 0.5rem;
}
</style>

<div class="materias-promocion-page">
<div class="container mb-4">
  <div class="text-center mb-4">
    <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(1.5rem, 3.5vw, 2.5rem); color: #78350f; letter-spacing: 0.02em;">CAMBIAR TIPO DE PROMOCIÓN</h1>
    <p class="lead text-muted">Seleccione la carrera y el año para ver las materias y establecer su condición de promoción</p>
  </div>

  <div class="alert alert-info-custom mb-4" role="alert">
    <i class="fas fa-lightbulb"></i> &nbsp;&nbsp;&nbsp; Primero seleccione la carrera, luego el año. Podrá establecer si una materia se promociona por <i>promoción directa</i> (con 7) o <i>promoción directa foba</i> (con 6).
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card card-promocion">
        <div class="card-header">Filtros</div>
        <div class="card-body">
<div class="row g-3 mb-4">
  <div class="form-group col-md-4">
    <label for="selectCarrera" class="form-label">Carrera</label>
    <select class="form-select" id="selectCarrera" name="selectCarrera">
      <option value="0" selected>Seleccionar una carrera</option>
      <?php
          $listCarreras = $db->query("SELECT * FROM aa_carreras WHERE institucion_id = ?", [$instId])->results();
          foreach ($listCarreras as $carrera) {
            echo "<option value='".$carrera->id."'>".htmlspecialchars($carrera->carrera)."</option>";
          }
      ?>
    </select>
  </div>

  <div class="form-group col-md-3">
    <label for="materiasAnios" class="form-label">Año</label>
    <div id="llenarAnios">
      <select class="form-select" id="materiasAnios" disabled>
        <option value="0" selected>Seleccione carrera primero</option>
      </select>
    </div>
  </div>
</div>

<div id="llenarMaterias" style="display:none;"></div>

<div class="mb-4">
  <label class="form-label">Materias</label>
  <div id="tabla" class="rounded" style="background-color: #fff; border: 1px solid rgba(120, 53, 15, 0.15); overflow: hidden;"></div>
</div>

<div class="row g-3">
  <div class="col-sm-4">
    <label for="condicion" class="form-label">Cambiar condición</label>
    <select class="form-select" id="condicion" disabled>
      <option value="0" selected>Seleccione materias y condición</option>
      <?php
          $condiciones = $db->query("SELECT * FROM aa_condiciones WHERE institucion_id = ?", [$instId])->results();
          foreach ($condiciones as $key) {
            echo "<option value='$key->id'>".htmlspecialchars($key->condicion)."</option>";
          }
      ?>
    </select>
  </div>
  <div class="col-md-3 d-flex align-items-end">
    <button type="button" class="btn btn-primary" id="boton" disabled>Aplicar</button>
  </div>
</div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>


<script src="../js/pages/materias.js"></script>


