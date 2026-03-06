<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}






?>


<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

@media print{@page {size: landscape}}

.listado-asistencia-page {
  font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
}
.listado-asistencia-page .card-asistencia {
  background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 50%, #fef9c3 100%);
  border: 1px solid rgba(180, 83, 9, 0.12);
  box-shadow: 0 4px 16px rgba(180, 83, 9, 0.06), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.75rem;
  overflow: hidden;
}
.listado-asistencia-page .card-asistencia .card-header {
  background: linear-gradient(to right, rgba(180, 83, 9, 0.15), rgba(217, 119, 6, 0.08));
  border-bottom: 1px solid rgba(180, 83, 9, 0.2);
  font-weight: 600;
  color: #92400e;
  padding: 1rem 1.5rem;
  font-size: 1.1rem;
}
.listado-asistencia-page .card-asistencia .form-label,
.listado-asistencia-page .card-asistencia label {
  font-weight: 500;
  color: #78350f;
  font-size: 0.9rem;
}
.listado-asistencia-page .card-asistencia .form-select {
  background-color: #fff;
  border-color: rgba(180, 83, 9, 0.25);
  border-radius: 0.5rem;
}
.listado-asistencia-page .card-asistencia .form-select:focus {
  border-color: rgba(180, 83, 9, 0.5);
  box-shadow: 0 0 0 3px rgba(180, 83, 9, 0.12);
}
.listado-asistencia-page .card-asistencia .form-select:disabled {
  background-color: #fefce8;
  color: #a16207;
}
.listado-asistencia-page #print-table {
  background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
  border: none;
  border-radius: 0.5rem;
  font-weight: 600;
  padding: 0.65rem 1.5rem;
  box-shadow: 0 2px 8px rgba(180, 83, 9, 0.3);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.listado-asistencia-page #print-table:hover:not(:disabled) {
  background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
  box-shadow: 0 4px 12px rgba(180, 83, 9, 0.35);
  transform: translateY(-1px);
}
.listado-asistencia-page #print-table:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
</style>





<div class="listado-asistencia-page">
  <div class="container mb-4">
    <div class="text-center mb-4">
      <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(2rem, 4vw, 3rem); color: #92400e; letter-spacing: 0.02em;">LISTADOS DE ASISTENCIAS</h1>
      <p class="lead text-muted">Seleccione los criterios para generar el listado de asistencia</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="card card-asistencia">
          <div class="card-header">Filtros de búsqueda</div>
          <div class="card-body">
            <div class="row g-3 mb-4">
              <div class="form-group col-md-6 col-lg-2">
                <label for="selectCarrera" class="form-label">Carrera</label>
                <select class="form-select" id="selectCarrera" name="selectCarrera">
                  <option value="0" selected>Seleccionar carrera</option>
                  <?php
                      $instId = getInstitucionIdForRead();
                      $listCarreras = $db->query("SELECT * FROM aa_carreras WHERE institucion_id = ?", [$instId])->results();
                      foreach ($listCarreras as $carrera) {
                        echo "<option value='".$carrera->id."'>".htmlspecialchars($carrera->carrera)."</option>";
                      }
                  ?>
                </select>
              </div>

              <div class="form-group col-md-6 col-lg-2">
                <label for="materiasAnios" class="form-label">Año</label>
                <div id="llenarAnios">
                  <select class="form-select" id="materiasAnios" disabled>
                    <option value="0" selected>Seleccione carrera primero</option>
                  </select>
                </div>
              </div>

              <div class="form-group col-md-6 col-lg-2">
                <div id="llenarMaterias">
                  <label for="materias" class="form-label">Materia</label>
                  <select class="form-select" id="materias" disabled>
                    <option value="0" selected>Seleccione año primero</option>
                  </select>
                </div>
              </div>

              <div class="form-group col-md-6 col-lg-2">
                <label for="selectdivision" class="form-label">División</label>
                <select class="form-select" id="selectdivision" name="selectdivision" disabled>
                  <option value="0" selected>Seleccione materia primero</option>
                  <option value="U">U</option>
                  <option value="A">A</option>
                  <option value="B">B</option>
                </select>
              </div>

              <div class="form-group col-md-6 col-lg-2">
                <label for="aniocursada" class="form-label">Año cursada</label>
                <select class="form-select" id="aniocursada" name="aniocursada" disabled>
                  <option value="0" selected>Seleccione división primero</option>
                  <?php for($i = 2000; $i < 2030; $i++) echo "<option value='$i'>$i</option>"; ?>
                </select>
              </div>

              <div class="form-group col-md-6 col-lg-2 d-flex align-items-end">
                <button id="print-table" class="btn btn-primary w-100" disabled>Ver Listado</button>
              </div>
            </div>

            <div class="form-group">
              <div id="query"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

                
<!-- FORMULARIO -->
<form action="../xmlhttp/listado_asistencia.php" method="POST" id="form" hidden>
          
          <input type="text" name="sendcarrera" id="sendcarrera" value="0" >
          <input type="text" name="sendfecha" id="sendfecha" value="0" >
          <input type="text" name="sendmateria" id="sendmateria" value="0" > 
          <input type="text" name="sendivision" id="sendivision" value="0" > 
                 
</form>



<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>




<script src="../js/pages/listado_asistencia.js"></script>