<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
.card-alta-alumno {
  background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #eff6ff 100%);
  border: 1px solid rgba(29, 78, 216, 0.12);
  box-shadow: 0 4px 16px rgba(29, 78, 216, 0.06), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.5rem;
  overflow: hidden;
}
.card-alta-alumno .card-header {
  background: linear-gradient(to right, rgba(29, 78, 216, 0.1), rgba(29, 78, 216, 0.05));
  border-bottom: 1px solid rgba(29, 78, 216, 0.15);
  font-weight: 600;
  color: #1d4ed8;
  padding: 0.85rem 1.25rem;
}
.card-alta-alumno .section-header {
  font-size: 0.9rem;
  font-weight: 600;
  color: #1d4ed8;
  margin: 1.25rem 0 0.75rem 0;
  padding-bottom: 0.35rem;
  border-bottom: 1px solid rgba(29, 78, 216, 0.2);
}
.card-alta-alumno .section-header:first-child { margin-top: 0; }
.card-alta-alumno .form-control,
.card-alta-alumno .form-select {
  background-color: #fff;
  border-color: rgba(29, 78, 216, 0.2);
}
.card-alta-alumno .form-control:focus,
.card-alta-alumno .form-select:focus {
  border-color: rgba(29, 78, 216, 0.5);
  box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.1);
}
</style>
<link rel="stylesheet" type="text/css" href="../css/custom.css">

<div class="container mb-4">
  <div class="text-center mb-4">
    <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(2rem, 4vw, 3rem); color: #1d4ed8; letter-spacing: 0.02em;">INGRESO DE ALUMNOS</h1>
    <p class="lead text-muted">Complete los datos para dar de alta a un nuevo alumno</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card card-alta-alumno">
        <div class="card-header">Datos del alumno</div>
        <div class="card-body">
          <form method="POST" action="../crud/insert.php">

            <div class="section-header">Datos personales</div>
            <div class="row g-3">
              <div class="col-md-4">
                <label for="apellido" class="form-label">Apellido</label>
                <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Apellido" required onkeypress="limitKeypress(event,this.value,50)">
              </div>
              <div class="col-md-4">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre" required onkeypress="limitKeypress(event,this.value,50)">
              </div>
              <div class="col-md-2">
                <label for="dni" class="form-label">DNI</label>
                <input type="number" class="form-control" id="dni" name="dni" placeholder="DNI" required onkeydown="noPuntoComa(event)" onkeypress="limitKeypress(event,this.value,8)">
              </div>
              <div class="col-md-2">
                <label for="sexo" class="form-label">Sexo</label>
                <select id="sexo" class="form-select" name="sexo">
                  <option value="M" selected>Masculino</option>
                  <option value="F">Femenino</option>
                  <option value="O">Otro</option>
                </select>
              </div>
              <div class="col-md-3">
                <label for="fecha_nac" class="form-label">Fecha de nacimiento</label>
                <input type="date" class="form-control" id="fecha_nac" name="fecha_nac" required>
              </div>
              <div class="col-md-9">
                <label for="input_nac" class="form-label">Ciudad de nacimiento</label>
                <input type="text" class="form-control" id="input_nac" name="input_nac" placeholder="Ciudad de nacimiento" required onkeypress="limitKeypress(event,this.value,20)">
                <div id="prueba"></div>
              </div>
            </div>

            <div class="section-header">Contacto</div>
            <div class="row g-3">
              <div class="col-md-3">
                <label for="telefono" class="form-label">Teléfono</label>
                <input type="number" class="form-control" id="telefono" name="telefono" placeholder="Teléfono" onkeydown="noPuntoComa(event)" onkeypress="limitKeypress(event,this.value,12)" required>
              </div>
              <div class="col-md-3">
                <label for="telefono_contacto" class="form-label">Teléfono de contacto</label>
                <input type="number" class="form-control" id="telefono_contacto" name="telefono_contacto" placeholder="Tel. de contacto" onkeydown="noPuntoComa(event)" onkeypress="limitKeypress(event,this.value,12)" required>
              </div>
              <div class="col-md-4">
                <label for="vinculo" class="form-label">Vínculo (contacto)</label>
                <input type="text" class="form-control" id="vinculo" name="vinculo" placeholder="Ej: Madre, Padre..." onkeypress="limitKeypress(event,this.value,35)" required>
              </div>
              <div class="col-md-12">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="correo@ejemplo.com" onkeypress="limitKeypress(event,this.value,100)" required>
              </div>
            </div>

            <div class="section-header">Dirección</div>
            <div class="row g-3">
              <div class="col-12">
                <label for="direccion" class="form-label">Dirección</label>
                <input type="text" class="form-control" id="direccion" name="direccion" placeholder="Calle, número, piso..." onkeypress="limitKeypress(event,this.value,50)" required>
              </div>
              <div class="col-md-4">
                <label for="input_resid" class="form-label">Ciudad de residencia</label>
                <input type="text" class="form-control" id="input_resid" name="input_resid" placeholder="Ciudad de residencia" onkeypress="limitKeypress(event,this.value,50)" required>
              </div>
              <div class="col-md-2">
                <label for="cp" class="form-label">Código postal</label>
                <input type="text" class="form-control" id="cp" name="cp" placeholder="CP" onkeydown="noPuntoComa(event)" onkeypress="limitKeypress(event,this.value,10)" required>
              </div>
            </div>

            <input type="hidden" id="regular" name="regular" value="1">
            <input type="hidden" id="insert" name="insert" value="insertAlumn">

            <div class="form-check mt-4 mb-3">
              <input class="form-check-input" type="checkbox" id="flexCheckDefault" required>
              <label class="form-check-label" for="flexCheckDefault">
                He comprobado todos los datos y son correctos
              </label>
            </div>

            <div class="text-center pt-2">
              <button type="submit" class="btn btn-danger px-5 fw-bolder">Dar de Alta</button>
            </div>
          </form>
        </div>
      </div>

      <div class="card card-alta-alumno mt-4 mb-5">
        <div class="card-header"><i class="fas fa-file-excel me-2"></i>Importar alumnos desde Excel</div>
        <div class="card-body">
          <p class="text-muted mb-3">Seleccione un archivo Excel (.xlsx, .xls). Luego asigne cada columna del Excel al campo correspondiente del formulario de alumno.</p>
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label for="fileExcel" class="form-label">Archivo Excel</label>
              <input type="file" class="form-control" id="fileExcel" accept=".xlsx,.xls">
            </div>
          </div>
          <div id="importExcelOverlay" style="display:none;" class="border rounded p-4 bg-white shadow-sm mb-3 text-center">
            <div class="mb-3"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>
            <div id="importExcelOverlayMsg" class="fw-semibold text-primary mb-2">Mapeando campos...</div>
            <div class="progress" style="height:8px;">
              <div id="importExcelProgress" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width:0%"></div>
            </div>
            <div id="importExcelProgressPct" class="small text-muted mt-1">0%</div>
          </div>
          <div id="importMappingContainer" style="display:none;" class="border rounded p-3 bg-light mb-3">
            <h6 class="mb-3">Mapeo de columnas: asigne cada campo del formulario a una columna del Excel</h6>
            <div id="importMappingRows" class="row g-2"></div>
            <div class="mt-4 pt-3 border-top">
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="chkInscribirMaterias">
                <label class="form-check-label" for="chkInscribirMaterias">
                  Inscribir automáticamente a los alumnos importados en materias seleccionadas
                </label>
              </div>
              <div id="importInscripcionParams" style="display:none;" class="border rounded p-3 bg-white mb-3">
                <h6 class="mb-3">Parámetros de inscripción</h6>
                <div class="row g-3 mb-3">
                  <div class="col-md-2">
                    <label for="importFechaInscripcion" class="form-label">Fecha inscripción</label>
                    <input type="date" id="importFechaInscripcion" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                  </div>
                  <div class="col-md-4">
                    <label for="importCarrera" class="form-label">Carrera</label>
                    <select class="form-select" id="importCarrera" name="importCarrera">
                      <option value="0" selected>Seleccione carrera</option>
                      <?php
                      $listCarreras = $db->query("SELECT * FROM aa_carreras")->results();
                      foreach ($listCarreras as $c) {
                        echo "<option value='".(int)$c->id."'>".htmlspecialchars($c->carrera)."</option>";
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label for="importAnio" class="form-label">Año</label>
                    <select class="form-select" id="importAnio" disabled>
                      <option value="0" selected>Seleccione carrera primero</option>
                    </select>
                  </div>
                </div>
                <div id="importMateriasContainer" style="display:none;">
                  <div class="d-flex align-items-center justify-content-between mb-2">
                    <label class="form-label mb-0">Materias a inscribir</label>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="checkbox" id="chkSeleccionarTodasMaterias">
                      <label class="form-check-label small" for="chkSeleccionarTodasMaterias">Seleccionar todas</label>
                    </div>
                  </div>
                  <div id="importMateriasCheckboxes" class="d-flex flex-wrap gap-3"></div>
                </div>
              </div>
            </div>
            <div class="mt-3">
              <div class="d-flex flex-wrap align-items-start gap-2">
                <button type="button" id="btnImportarExcel" class="btn btn-primary"><i class="fas fa-upload me-1"></i>Importar</button>
                <div id="importResult" class="flex-grow-1"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!--FOOTER-->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>

<script>
  window.IMPORT_ALUMNOS_AJAX_URL = '../ajax/importar_alumnos_excel.php';
  window.AJAX_BASE = '../ajax/';
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="<?=$us_url_root?>js/pages/importar_alumnos_excel.js"></script>
<script src="<?=$us_url_root?>js/validacionalta.js"></script>  

