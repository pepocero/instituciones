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

@media print {
    body * {
      visibility: hidden;
    }
    #imprimir, #imprimir * {
      visibility: visible;
    }
    #imprimir {
      position: absolute;
      left: 0;
      top: 0;
    }
}

.listado-cuatrimestre-page {
  font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
}
.listado-cuatrimestre-page .card-cuatrimestre {
  background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%);
  border: 1px solid rgba(22, 163, 74, 0.12);
  box-shadow: 0 4px 16px rgba(22, 163, 74, 0.06), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.75rem;
  overflow: hidden;
}
.listado-cuatrimestre-page .card-cuatrimestre .card-header {
  background: linear-gradient(to right, rgba(22, 163, 74, 0.15), rgba(34, 197, 94, 0.08));
  border-bottom: 1px solid rgba(22, 163, 74, 0.2);
  font-weight: 600;
  color: #166534;
  padding: 1rem 1.5rem;
  font-size: 1.1rem;
}
.listado-cuatrimestre-page .card-cuatrimestre .form-label,
.listado-cuatrimestre-page .card-cuatrimestre label {
  font-weight: 500;
  color: #14532d;
  font-size: 0.9rem;
}
.listado-cuatrimestre-page .card-cuatrimestre .form-select {
  background-color: #fff;
  border-color: rgba(22, 163, 74, 0.25);
  border-radius: 0.5rem;
}
.listado-cuatrimestre-page .card-cuatrimestre .form-select:focus {
  border-color: rgba(22, 163, 74, 0.5);
  box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.12);
}
.listado-cuatrimestre-page .card-cuatrimestre .form-select:disabled {
  background-color: #f0fdf4;
  color: #15803d;
}
.listado-cuatrimestre-page #print-table {
  background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
  border: none;
  border-radius: 0.5rem;
  font-weight: 600;
  padding: 0.65rem 1.5rem;
  box-shadow: 0 2px 8px rgba(22, 163, 74, 0.3);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.listado-cuatrimestre-page #print-table:hover:not(:disabled) {
  background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
  box-shadow: 0 4px 12px rgba(22, 163, 74, 0.35);
  transform: translateY(-1px);
}
.listado-cuatrimestre-page #print-table:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
.listado-cuatrimestre-page #btnAgregarNotas {
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  border: none;
  color: #fff;
  font-weight: 600;
  border-radius: 0.5rem;
  padding: 0.65rem 1rem;
}
.listado-cuatrimestre-page #btnAgregarNotas:hover:not(:disabled) {
  background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
  color: #fff;
}
.listado-cuatrimestre-page #btnAgregarNotas:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
#tabla_acreditacion_listado_wrap .tabulator {
  min-width: 1100px;
}
</style>

<div class="listado-cuatrimestre-page">
  <div class="container mb-4">
    <div class="text-center mb-4">
      <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(2rem, 4vw, 3rem); color: #166534; letter-spacing: 0.02em;">AGREGAR NOTAS Y GENERAR LISTADO</h1>
      <p class="lead text-muted">Seleccione los criterios para agregar notas a una determinada materia. Tambien se puede generar un listado de alumnos </p>
    </div>

    <div class="row justify-content-center">
      <div class="col-12 col-xl-11">
        <div class="card card-cuatrimestre">
          <div class="card-header">Agregar notas y ver listado</div>
          <div class="card-body">
            <div class="row g-3 mb-4">
              <div class="form-group col-md-6 col-lg-2">
                <label for="selectCarrera" class="form-label">Carrera</label>
                <select class="form-select" id="selectCarrera" name="selectCarrera" onchange="showCarrera()">
                  <option value="0" selected>Seleccionar carrera</option>
                  <?php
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
                <label for="aniocursada" class="form-label">Ciclo lectivo</label>
                <select class="form-select" id="aniocursada" name="aniocursada" disabled onchange="aniocursada(this.value)">
                  <option value="0" selected>Seleccione materia primero</option>
                  <?php for($i = 2000; $i < 2030; $i++) echo "<option value='$i'>$i</option>"; ?>
                </select>
              </div>

              <div class="form-group col-md-12 col-lg-4 d-flex align-items-end gap-1 flex-wrap">
                <button id="print-table" class="btn btn-primary flex-grow-1" disabled>Ver Listado</button>
                <button type="button" id="btnAgregarNotas" class="btn btn-success flex-grow-1" disabled title="Cargar tabla de acreditación para agregar notas">Agregar Notas</button>
                <button type="button" id="btnResetFiltros" class="btn btn-outline-secondary" title="Resetear filtros">Resetear</button>
              </div>
            </div>

            <div id="tablaAcreditacionContainer" style="display:none;" class="mt-4">
              <h6 class="mb-2 text-success">Acreditación - Editar notas</h6>
              <div id="tabla_acreditacion_listado_wrap" class="border rounded overflow-auto" style="min-height: 320px; max-height: 420px;">
                <div id="tabla_acreditacion_listado"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- FORMULARIO -->
<form action="../xmlhttp/listado_cuatrimestre.php" method="POST" id="form" hidden>
          <input type="text" name="sendcarrera" id="sendcarrera" value="0" >
          <input type="text" name="sendmateria" id="sendmateria" value="0" > 
          <input type="text" name="sendanio" id="sendanio" value="0" >
</form> 


<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>

<script src="../js/pages/listado_cuatrimestre.js"></script>