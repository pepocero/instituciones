<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$preinscripcion = $db->query("SELECT aa_preinscripcion.id, aa_preinscripcion.fecha, aa_alumnos.id AS idal, CONCAT_WS(' ', aa_alumnos.nombre, aa_alumnos.apellido) AS alumno , aa_preinscripcion.materia AS idmateria, aa_preinscripcion.carrera AS idcarrera, aa_materias.materia, aa_carreras.carrera, aa_preinscripcion.observaciones, aa_preinscripcion.inscripto
FROM aa_preinscripcion, aa_materias, aa_carreras, aa_alumnos
WHERE aa_preinscripcion.materia = aa_materias.id AND aa_preinscripcion.carrera = aa_carreras.id AND aa_preinscripcion.alumno = aa_alumnos.id")->results();
$jsonpre = json_encode($preinscripcion);
//echo $jsonpre;
// Verificar si se hizo clic en el botón de cambio
if (isset($_POST['toggle_onoff'])) {
    $rowAct = $db->query("SELECT onoff FROM activaciones WHERE page = 'preinscripciones'")->first();
    $currentValue = (is_object($rowAct) && isset($rowAct->onoff)) ? (int)$rowAct->onoff : 0;

    // Calcular el nuevo valor (1 -> 0, 0 -> 1)
    $newValue = $currentValue == 1 ? 0 : 1;

    // Actualizar el valor en la base de datos
    $db->update('activaciones', ['page' => 'preinscripciones'], ['onoff' => $newValue]);

    // Evitar redirección infinita
    echo "<script>location.href='preinscripciones.php';</script>";
    exit(); // Asegúrate de detener la ejecución después de la redirección
}

$rowAct = $db->query("SELECT onoff FROM activaciones WHERE page = 'preinscripciones'")->first();
$currentStatus = (is_object($rowAct) && isset($rowAct->onoff)) ? (int)$rowAct->onoff : 0;
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
.preins-card {
  background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 50%, #e0f2fe 100%);
  border: 1px solid rgba(37, 99, 235, 0.15);
  box-shadow: 0 4px 20px rgba(37, 99, 235, 0.06), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.75rem;
  overflow: hidden;
}
.preins-card .preins-header {
  background: linear-gradient(to right, rgba(37, 99, 235, 0.12), rgba(37, 99, 235, 0.05));
  border-bottom: 1px solid rgba(37, 99, 235, 0.15);
  padding: 1rem 1.25rem;
  font-weight: 600;
  color: #1d4ed8;
  font-size: 1rem;
}
.preins-card .preins-body {
  padding: 1.25rem;
  background: #fff;
}
.preins-toggle-card {
  background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #ecfdf5 100%);
  border: 1px solid rgba(22, 163, 74, 0.15);
  box-shadow: 0 4px 20px rgba(22, 163, 74, 0.06), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.75rem;
  overflow: hidden;
}
.preins-toggle-card .preins-header {
  background: linear-gradient(to right, rgba(22, 163, 74, 0.12), rgba(22, 163, 74, 0.05));
  border-bottom: 1px solid rgba(22, 163, 74, 0.15);
  color: #166534;
}
.preins-status-badge {
  padding: 0.6rem 1.25rem;
  border-radius: 0.5rem;
  font-weight: 600;
  font-size: 1.1rem;
}
.preins-status-badge.activo { background: rgba(22, 163, 74, 0.15); color: #166534; }
.preins-status-badge.inactivo { background: rgba(220, 38, 38, 0.12); color: #b91c1c; }
/* Botones de acción en tabla preinscripciones */
.btn-preins-validar, .btn-preins-validada {
  display: inline-block;
  padding: 0.4rem 0.85rem;
  border-radius: 0.4rem;
  font-size: 0.85rem;
  font-weight: 400;
  text-align: center;
  white-space: nowrap;
  border: 1px solid transparent;
  box-shadow: 0 1px 3px rgba(0,0,0,0.12);
  cursor: pointer;
}
.btn-preins-validar {
  background: #2563eb;
  color: #fff;
  border-color: #1d4ed8;
}
.btn-preins-validar:hover { background: #1d4ed8; }
.btn-preins-validada {
  background: #22c55e;
  color: #fff;
  border-color: #16a34a;
  cursor: default;
  opacity: 0.9;
}
.wrap-btn-preins {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 0.35rem 0;
  min-height: 2.2rem;
}
</style>

<div class="container py-4">
  <div class="text-center mb-4">
    <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(1.5rem, 3.5vw, 2.5rem); color: #1d4ed8; letter-spacing: 0.02em;">PRE-INSCRIPCIONES</h1>
    <p class="text-muted mb-0">Gestión de preinscripciones a materias</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-11">
      <div class="card preins-card mb-4">
        <div class="preins-header">
          <i class="fas fa-filter mr-2"></i>Filtros
        </div>
        <div class="preins-body">
          <div class="mb-3">
            <button class="btn btn-info mr-2 mb-2" id="filter-novalidado">Ver sin validar</button>
            <button class="btn btn-danger mr-2 mb-2" id="filter-validado">Ver validados</button>
            <button class="btn btn-warning mb-2" id="filter-clear">Ver Todo</button>
          </div>
          <div id="tabla_preinscripciones"></div>
        </div>
      </div>

      <div class="card preins-toggle-card mb-4">
        <div class="preins-header">
          <i class="fas fa-power-off mr-2"></i>Activar / Desactivar preinscripciones
        </div>
        <div class="preins-body">
          <div class="alert alert-info mb-3 rounded" role="alert">
            <i class="fas fa-info-circle mr-2"></i>
            Este botón permite <strong>activar</strong> o <strong>desactivar</strong> la funcionalidad de preinscripciones en las fichas de los alumnos cuando ingresan al sistema.
          </div>
          <div class="text-center mb-3">
            <span class="preins-status-badge <?php echo $currentStatus == 1 ? 'activo' : 'inactivo'; ?>">
              <?php echo $currentStatus == 1 ? 'Las preinscripciones están activadas' : 'Las preinscripciones están desactivadas'; ?>
            </span>
          </div>
          <form method="post" class="text-center">
            <button type="submit" name="toggle_onoff" class="btn <?php echo $currentStatus == 1 ? 'btn-danger' : 'btn-success'; ?> btn-lg px-4">
              <?php echo $currentStatus == 1 ? 'Desactivar Preinscripciones' : 'Activar Preinscripciones'; ?>
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<form method="POST" action="ficha_legajo.php" id="formStudent">
  <input type="text" id="id" name="id" hidden="true" value="">
</form>

<div style="height: 5rem;"></div>

<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>

<!-- TEMA TABULATOR 
<link href="<?=$us_url_root?>css/tabulator/celeste.css" rel="stylesheet">
-->
<script src="<?=$us_url_root?>js/pages/preinscripciones.js"></script>