<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$id = Input::get('alumno');
$datosAlumno = $db->query("SELECT nombre, apellido FROM aa_alumnos WHERE id = ?", [$id])->results();
$nombreApellido = '';
foreach ($datosAlumno as $key) {
    $nombreApellido = $key->nombre . " " . $key->apellido;
}
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

.inscripcion-page {
  font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
}
.inscripcion-page .card-inscripcion {
  background: #fff;
  border: 1px solid rgba(0, 0, 0, 0.08);
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
  border-radius: 0.75rem;
  overflow: hidden;
}
.inscripcion-page .card-inscripcion .card-header {
  background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
  border-bottom: none;
  font-weight: 600;
  color: #fff;
  padding: 1rem 1.5rem;
  font-size: 1rem;
}
.inscripcion-page .card-inscripcion .card-body {
  padding: 1.5rem;
}
.inscripcion-page .form-label {
  font-weight: 500;
  color: #4c1d95;
  font-size: 0.9rem;
}
.inscripcion-page .form-select, .inscripcion-page .form-control {
  border: 1px solid #c4b5fd;
  border-radius: 0.5rem;
}
.inscripcion-page .form-select:focus, .inscripcion-page .form-control:focus {
  border-color: #8b5cf6;
  box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2);
}
.inscripcion-page .form-select:disabled {
  background-color: #f5f3ff;
  color: #64748b;
}
#tabuMat {
  background: #fff;
  border: 1px solid #c4b5fd;
  border-radius: 0.5rem;
  overflow: hidden;
  min-height: 20rem;
}
.inscripcion-page .btn-inscribir {
  background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
  border: none;
  color: #fff;
  font-weight: 600;
  border-radius: 0.5rem;
  padding: 0.6rem 1.5rem;
}
.inscripcion-page .btn-inscribir:hover {
  background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
  color: #fff;
}
#llenarMaterias { display: none !important; }
</style>

<div class="inscripcion-page">
<div class="container mb-4">
  <a href="<?php echo '../php/ficha_legajo.php?id=' . $id; ?>" class="btn btn-outline-secondary mb-3">
    <i class="fas fa-angle-double-left"></i> Volver a la ficha del alumno
  </a>

  <div class="text-center mb-3">
    <h1 style="font-family: 'Anton', sans-serif; font-size: clamp(1.3rem, 3vw, 2rem); color: #6d28d9; letter-spacing: 0.02em;">
      Inscripción a materias
    </h1>
    <p class="lead text-muted mb-0"><?php echo htmlspecialchars($nombreApellido); ?></p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card card-inscripcion">
        <div class="card-header">Seleccionar materias</div>
        <div class="card-body">
          <div class="alert alert-info border-0 bg-light mb-4" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Seleccione la fecha, carrera y año</strong> para cargar las materias disponibles e inscribir al alumno.
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-2">
              <label for="fechaInscripcion" class="form-label">Fecha inscripción</label>
              <input type="date" id="fechaInscripcion" class="form-control" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="col-md-4">
              <label for="selectCarrera" class="form-label">Carrera</label>
              <select class="form-select" id="selectCarrera" name="selectCarrera" disabled>
                <option value="0" selected>Seleccione fecha primero</option>
                <?php
                  $listCarreras = $db->query("SELECT * FROM aa_carreras")->results();
                  foreach ($listCarreras as $carrera) {
                    echo "<option value='".$carrera->id."'>".htmlspecialchars($carrera->carrera)."</option>";
                  }
                ?>
              </select>
            </div>
            <div class="col-md-3">
              <label for="materiasAnios" class="form-label">Año</label>
              <div id="llenarAnios">
                <select class="form-select" disabled>
                  <option value="0">Seleccione carrera primero</option>
                </select>
              </div>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label">Materias disponibles</label>
            <div id="tabuMat" style="min-height: 20rem;"></div>
          </div>

          <div id="llenarMaterias"></div>

          <div class="d-flex justify-content-end">
            <button type="button" id="botonInscribir" class="btn btn-inscribir" disabled>
              <i class="fas fa-user-plus me-1"></i> Inscribir alumno a la materia seleccionada
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="mt-4">
    <div class="alert alert-warning border-0 col-lg-8 mx-auto" role="alert">
      <p class="mb-2"><strong>Ingreso directo al primer año</strong></p>
      <p class="small mb-2">Tildar esta casilla para el ingreso directo al primer año de la Tecnicatura en Actuación y/o el Profesorado en Teatro.</p>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" id="checkbox">
        <label class="form-check-label" for="checkbox">FOBA Teatro para Adolescentes aprobada</label>
      </div>
      <button type="button" id="botonFoba" class="btn btn-warning fw-bold mt-2" disabled>
        <i class="fas fa-graduation-cap me-1"></i> Inscribir alumno al Profesorado de Teatro
      </button>
    </div>
  </div>

  <div class="mt-5">
    <div class="text-center mb-3">
      <h2 style="font-family: 'Anton', sans-serif; font-size: clamp(1.1rem, 2.5vw, 1.5rem); color: #6d28d9;">Solicitudes de preinscripción</h2>
    </div>
    <div class="card card-inscripcion">
      <div class="card-body">
        <div id="tabupre"></div>
      </div>
    </div>
  </div>
</div>
</div>

<form id="enviar" method="POST" action="../xmlhttp/xmlhttp_inscribir2.php" hidden>
  <input type="hidden" name="sendFecha" id="sendFecha" value="">
  <input type="hidden" name="sendCarrera" id="sendCarrera" value="">
  <input type="hidden" name="sendAlumno" id="sendAlumno" value="">
  <input type="hidden" name="sendMateria" id="sendMateria" value="">
  <input type="hidden" name="sendIdPre" id="sendIdPre" value="">
  <input type="hidden" name="sendCond" id="sendCond" value="">
</form>
<input type="hidden" name="id" id="id" value="<?php echo $id; ?>">

<div style="height: 5rem;"></div>

<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>
<script src="<?=$us_url_root?>js/pages/inscripcion_materias.js"></script>
