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

.ver-materias-profesor-page {
  font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
}
.ver-materias-profesor-page .card-profesor-materia {
  background: linear-gradient(135deg, #fef7ed 0%, #ffedd5 50%, #fed7aa 100%);
  border: 1px solid rgba(120, 53, 15, 0.12);
  box-shadow: 0 4px 16px rgba(120, 53, 15, 0.06), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.75rem;
  overflow: hidden;
}
.ver-materias-profesor-page .card-profesor-materia .card-header {
  background: linear-gradient(to right, rgba(120, 53, 15, 0.15), rgba(146, 64, 14, 0.08));
  border-bottom: 1px solid rgba(120, 53, 15, 0.2);
  font-weight: 600;
  color: #78350f;
  padding: 1rem 1.5rem;
  font-size: 1.1rem;
}
.ver-materias-profesor-page .card-profesor-materia .card-body {
  padding: 1.5rem;
}
.ver-materias-profesor-page .card-profesor-materia .form-label {
  font-weight: 500;
  color: #78350f;
  font-size: 0.9rem;
}
.ver-materias-profesor-page .card-profesor-materia .form-select {
  background-color: #fff;
  border-color: rgba(120, 53, 15, 0.25);
  border-radius: 0.5rem;
}
.ver-materias-profesor-page .card-profesor-materia .form-select:focus {
  border-color: rgba(120, 53, 15, 0.5);
  box-shadow: 0 0 0 3px rgba(120, 53, 15, 0.12);
}
.ver-materias-profesor-page .card-profesor-materia .form-select:disabled {
  background-color: #fff7ed;
  color: #9a3412;
}
.ver-materias-profesor-page #tablaProfesores {
  background: #fff;
  border: 1px solid rgba(120, 53, 15, 0.15);
  border-radius: 0.5rem;
  overflow: hidden;
}
.ver-materias-profesor-page .badge-titular { background-color: #78350f; }
.ver-materias-profesor-page .badge-sustituto { background-color: #9a3412; }
.ver-materias-profesor-page .fila-titular { background-color: rgba(120, 53, 15, 0.04); }
.ver-materias-profesor-page .fila-sustituto { background-color: rgba(154, 52, 18, 0.06); }
.ver-materias-profesor-page .fila-titular:hover,
.ver-materias-profesor-page .fila-sustituto:hover { background-color: rgba(120, 53, 15, 0.08) !important; }
.ver-materias-profesor-page #tablaProfesores .tabulator-cell { padding: 0.5rem 0.75rem; vertical-align: middle; }
</style>

<div class="ver-materias-profesor-page">
<div class="container mb-4">
  <div class="text-center mb-4">
    <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(1.5rem, 3.5vw, 2.5rem); color: #78350f; letter-spacing: 0.02em;">PROFESORES POR MATERIA</h1>
    <p class="lead text-muted">Seleccione carrera, año de cursada y materia. Opcionalmente filtre por ciclo lectivo para ver profesores titulares y suplentes con historial de sustituciones.</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card card-profesor-materia">
        <div class="card-header">Filtros</div>
        <div class="card-body">
          <div class="row g-3 mb-4 align-items-end">
            <div class="col-md-3">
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
            <div class="col-md-2">
              <label for="materiasAnios" class="form-label">Año</label>
              <div id="llenarAnios">
                <select class="form-select" id="materiasAnios" disabled>
                  <option value="0" selected>—</option>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <label for="selectMateria" class="form-label">Materia</label>
              <select class="form-select" id="selectMateria" disabled>
                <option value="0" selected>—</option>
              </select>
            </div>
            <div class="col-md-2">
              <label for="selectCicloLectivo" class="form-label" title="Año académico en que el alumno cursa la materia (ej: 2024)">Ciclo lectivo</label>
              <select class="form-select" id="selectCicloLectivo" disabled title="Filtrar por año académico">
                <option value="" selected>Todos</option>
              </select>
            </div>
          </div>

          <div class="mb-2">
            <label class="form-label">Profesores asignados</label>
            <div id="tablaProfesores" style="min-height: 120px;"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>
<script src="<?=$us_url_root?>js/pages/ver_materias_profesor.js"></script>
