<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

.ver-materias-page {
  font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
}
.ver-materias-page .card-ver-materias {
  background: linear-gradient(135deg, #fef7ed 0%, #ffedd5 50%, #fed7aa 100%);
  border: 1px solid rgba(120, 53, 15, 0.12);
  box-shadow: 0 4px 16px rgba(120, 53, 15, 0.06), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.75rem;
  overflow: hidden;
}
.ver-materias-page .card-ver-materias .card-header {
  background: linear-gradient(to right, rgba(120, 53, 15, 0.15), rgba(146, 64, 14, 0.08));
  border-bottom: 1px solid rgba(120, 53, 15, 0.2);
  font-weight: 600;
  color: #78350f;
  padding: 1rem 1.5rem;
  font-size: 1.1rem;
}
.ver-materias-page .card-ver-materias .card-body {
  padding: 1.5rem;
}
.ver-materias-page .card-ver-materias .form-label {
  font-weight: 500;
  color: #78350f;
  font-size: 0.9rem;
}
.ver-materias-page .card-ver-materias .form-select {
  background-color: #fff;
  border-color: rgba(120, 53, 15, 0.25);
  border-radius: 0.5rem;
}
.ver-materias-page .card-ver-materias .form-select:focus {
  border-color: rgba(120, 53, 15, 0.5);
  box-shadow: 0 0 0 3px rgba(120, 53, 15, 0.12);
}
.ver-materias-page .card-ver-materias .form-select:disabled {
  background-color: #fff7ed;
  color: #9a3412;
}
.ver-materias-page #orden_materias {
  background: linear-gradient(135deg, #c2410c 0%, #9a3412 100%);
  border: none;
  border-radius: 0.5rem;
  font-weight: 600;
  padding: 0.65rem 1.5rem;
  box-shadow: 0 2px 8px rgba(120, 53, 15, 0.3);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.ver-materias-page #orden_materias:hover:not(:disabled) {
  background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
  box-shadow: 0 4px 12px rgba(120, 53, 15, 0.35);
  transform: translateY(-1px);
}
.ver-materias-page #orden_materias:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
.ver-materias-page #tabuMat {
  background: #fff;
  border: 1px solid rgba(120, 53, 15, 0.15);
  border-radius: 0.5rem;
  overflow: hidden;
}
.ver-materias-page .alert-llamativo {
  background: linear-gradient(135deg, #fef3c7 0%, #fde68a 50%, #fcd34d 100%);
  border: 3px solid #b45309;
  color: #78350f;
  border-radius: 0.5rem;
  font-weight: 700;
  font-size: 1.1rem;
  padding: 1.25rem 1.5rem;
  box-shadow: 0 4px 12px rgba(217, 119, 6, 0.3);
  animation: alerta-pulso 2s ease-in-out infinite;
}
@keyframes alerta-pulso {
  0%, 100% { box-shadow: 0 4px 12px rgba(217, 119, 6, 0.3); }
  50% { box-shadow: 0 4px 20px rgba(217, 119, 6, 0.5); }
}
</style>

<div class="ver-materias-page">
<div class="container mb-4">
  <div class="text-center mb-4">
    <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(1.5rem, 3.5vw, 2.5rem); color: #78350f; letter-spacing: 0.02em;">ORDENAR MATERIAS</h1>
  </div>

  <div class="alert alert-llamativo mb-4 text-center" role="alert">
    <i class="fas fa-hand-point-up fa-lg"></i> &nbsp;&nbsp;&nbsp; <strong>Seleccione la carrera y el año</strong> para ver las materias y establecer su orden.
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card card-ver-materias">
        <div class="card-header">Filtros</div>
        <div class="card-body">
          <div class="row g-3 mb-4">
            <div class="form-group col-md-4">
              <label for="selectCarrera" class="form-label">Carrera</label>
              <select class="form-select" id="selectCarrera" name="selectCarrera" onchange="showCarrera()">
                <option value="0" selected>Seleccionar una carrera</option>
                <?php
                    $listCarreras = $db->query("SELECT * FROM aa_carreras")->results();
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

          <div class="mb-4">
            <label class="form-label">Materias del año</label>
            <div id="tabuMat"></div>
          </div>

          <div id="llenarMaterias" style="display:none;"></div>

          <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-primary" id="orden_materias" disabled>Establecer Orden de Materias</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

<form id="form" action="../ajax/orden_materias.php" method="post">
  <input type="text" id="idCarrera" name="idCarrera" hidden/>
  <input type="text" id="order" name="order" hidden/>
</form>

<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>

<script src="../js/pages/ver_materias.js"></script>
