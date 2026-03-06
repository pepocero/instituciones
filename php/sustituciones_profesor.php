<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
.card-nueva-sustitucion,
.card-historial-sustituciones {
  background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%);
  border: 1px solid rgba(22, 163, 74, 0.12);
  box-shadow: 0 4px 16px rgba(22, 163, 74, 0.06), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.5rem;
  overflow: hidden;
}
.card-nueva-sustitucion .card-header,
.card-historial-sustituciones .card-header {
  background: linear-gradient(to right, rgba(22, 163, 74, 0.15), rgba(34, 197, 94, 0.08));
  border-bottom: 1px solid rgba(22, 163, 74, 0.2);
  font-weight: 600;
  color: #166534;
  padding: 0.85rem 1.25rem;
}
.card-nueva-sustitucion .card-body,
.card-historial-sustituciones .card-body {
  background: transparent;
  padding: 1.25rem 1.5rem;
}
.card-nueva-sustitucion .form-label,
.card-historial-sustituciones .form-label {
  font-weight: 500;
  color: #14532d;
}
.card-nueva-sustitucion .form-control,
.card-nueva-sustitucion .form-select,
.card-historial-sustituciones .form-control,
.card-historial-sustituciones .form-select {
  background-color: #fff;
  border-color: rgba(22, 163, 74, 0.25);
}
.card-nueva-sustitucion .form-control:focus,
.card-nueva-sustitucion .form-select:focus,
.card-historial-sustituciones .form-control:focus,
.card-historial-sustituciones .form-select:focus {
  border-color: rgba(22, 163, 74, 0.5);
  box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.12);
}
#btnGuardarSust {
  background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
  border: none;
  box-shadow: 0 2px 8px rgba(22, 163, 74, 0.3);
}
#btnGuardarSust:hover {
  background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
  box-shadow: 0 4px 12px rgba(22, 163, 74, 0.35);
}
#btnLimpiarSust {
  border-color: rgba(22, 163, 74, 0.4);
  color: #166534;
}
#btnLimpiarSust:hover {
  background-color: rgba(22, 163, 74, 0.08);
  border-color: rgba(22, 163, 74, 0.5);
  color: #14532d;
}
#modalFeedback .modal-content {
  border-radius: 0.75rem;
  box-shadow: 0 10px 40px rgba(0,0,0,0.15);
  border: 1px solid rgba(22, 163, 74, 0.15);
}
#modalFeedback .modal-header .modal-title { font-weight: 600; }
#modalFeedback .btn-primary {
  background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
  border: none;
}
</style>

<div class="container">
  <div class="text-center mb-4">
    <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(2.5rem, 5vw, 4rem); color: #166534; letter-spacing: 0.02em;">SUSTITUCIONES DE PROFESORES</h1>
    <p class="text-muted">Registre cuando un profesor titular es sustituido (vacaciones, baja médica, etc.). Los legajos de alumnos mostrarán automáticamente al sustituto en el período indicado.</p>
  </div>

  <div class="alert alert-info small">
    <strong>Uso:</strong> Indique materia, carrera, profesor titular y sustituto, y las fechas. Deje fecha hasta vacía si la sustitución sigue vigente. División y año lectivo son opcionales.
  </div>

  <div class="card mb-4 card-nueva-sustitucion">
    <div class="card-header">Nueva sustitución</div>
    <div class="card-body">
      <div class="row mb-2">
        <div class="col-md-3">
          <label for="sustCarrera" class="form-label">Carrera</label>
          <select class="form-select" id="sustCarrera">
            <option value="0" selected>Seleccionar carrera</option>
            <?php foreach ($db->query("SELECT * FROM aa_carreras")->results() as $c): ?>
              <option value="<?= $c->id ?>"><?= htmlspecialchars($c->carrera) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2">
          <label for="sustAnio" class="form-label">Año materia</label>
          <select class="form-select" id="sustAnio" disabled><option value="0">—</option></select>
        </div>
        <div class="col-md-3">
          <label for="sustMateria" class="form-label">Materia</label>
          <select class="form-select" id="sustMateria" disabled><option value="0">—</option></select>
        </div>
        <div class="col-md-2">
          <label for="sustDivision" class="form-label">División (opc.)</label>
          <select class="form-select" id="sustDivision">
            <option value="">Todas</option>
            <option value="a">A</option>
            <option value="b">B</option>
            <option value="u">U</option>
          </select>
        </div>
        <div class="col-md-2">
          <label for="sustAnoLectivo" class="form-label">Año lectivo (opc.)</label>
          <input type="text" class="form-control" id="sustAnoLectivo" placeholder="Ej: 2024">
        </div>
      </div>
      <div class="row mb-2">
        <div class="col-md-4">
          <label for="filtroTitular" class="form-label">Profesor titular</label>
          <input type="text" class="form-control mb-1" id="filtroTitular" placeholder="Filtrar por apellido o DNI..." autocomplete="off">
          <select class="form-select" id="sustTitular">
            <option value="0" selected>Seleccionar</option>
          </select>
        </div>
        <div class="col-md-4">
          <label for="filtroSustituto" class="form-label">Profesor sustituto</label>
          <input type="text" class="form-control mb-1" id="filtroSustituto" placeholder="Filtrar por apellido o DNI..." autocomplete="off">
          <select class="form-select" id="sustSustituto">
            <option value="0" selected>Seleccionar</option>
          </select>
        </div>
        <div class="col-md-4">
          <label for="sustObservaciones" class="form-label">Observaciones (opc.)</label>
          <input type="text" class="form-control" id="sustObservaciones" placeholder="Vacaciones, baja médica...">
        </div>
      </div>
      <div class="row mb-2">
        <div class="col-md-3">
          <label for="sustFechaDesde" class="form-label">Fecha desde *</label>
          <div class="input-group">
            <input type="text" class="form-control" id="sustFechaDesde" placeholder="dd/mm/aaaa" maxlength="10" required>
            <button type="button" class="btn btn-outline-secondary" id="btnCalDesde" title="Abrir calendario"><i class="fas fa-calendar-alt"></i></button>
          </div>
        </div>
        <div class="col-md-3">
          <label for="sustFechaHasta" class="form-label">Fecha hasta (opc.)</label>
          <div class="input-group">
            <input type="text" class="form-control" id="sustFechaHasta" placeholder="dd/mm/aaaa" maxlength="10">
            <button type="button" class="btn btn-outline-secondary" id="btnCalHasta" title="Abrir calendario"><i class="fas fa-calendar-alt"></i></button>
          </div>
        </div>
        <div class="col-md-2 d-flex align-items-end gap-2">
          <button type="button" class="btn btn-primary" id="btnGuardarSust">Guardar</button>
          <button type="button" class="btn btn-outline-secondary" id="btnLimpiarSust">Limpiar datos</button>
        </div>
      </div>
    </div>
  </div>

  <div class="card card-historial-sustituciones">
    <div class="card-header">Historial de sustituciones</div>
    <div class="card-body">
      <div id="tablaSustituciones"></div>
    </div>
  </div>
</div>

<div style="height: 5rem;"></div>

<!-- Modal editar observaciones -->
<div class="modal fade" id="modalEditarObs" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Editar observaciones</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="editarObsId" value="">
        <label for="editarObsTexto" class="form-label">Observaciones</label>
        <textarea class="form-control" id="editarObsTexto" rows="3" placeholder="Vacaciones, baja médica..."></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" id="btnGuardarObs">Guardar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal de feedback -->
<div class="modal fade" id="modalFeedback" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title d-flex align-items-center" id="modalFeedbackTitle">
          <i id="modalFeedbackIcon" class="fas fa-check-circle text-success me-2" style="font-size: 1.5rem;"></i>
          <span id="modalFeedbackTitleText">Resultado</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body pt-1">
        <p id="modalFeedbackBody" class="mb-0"></p>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Aceptar</button>
      </div>
    </div>
  </div>
</div>

<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
<script src="<?= $us_url_root ?>js/pages/sustituciones_profesor.js"></script>
