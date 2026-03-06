<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

.correlativas-page {
  font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
}
.correlativas-page .card-correlativas {
  background: #fff;
  border: 1px solid rgba(0, 0, 0, 0.08);
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
  border-radius: 0.75rem;
  overflow: hidden;
}
.correlativas-page .card-correlativas .card-header {
  background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%);
  border-bottom: none;
  font-weight: 600;
  color: #fff;
  padding: 1rem 1.5rem;
  font-size: 1rem;
}
.correlativas-page .card-correlativas .card-body {
  padding: 1.5rem;
}
.correlativas-page .form-label {
  font-weight: 500;
  color: #134e4a;
  font-size: 0.9rem;
}
.correlativas-page .form-select {
  background-color: #fff;
  border: 1px solid #99f6e4;
  border-radius: 0.5rem;
}
.correlativas-page .form-select:focus {
  border-color: #2dd4bf;
  box-shadow: 0 0 0 3px rgba(45, 212, 191, 0.2);
}
.correlativas-page .form-select:disabled {
  background-color: #f0fdfa;
  color: #64748b;
}
#tabuMat {
  background: #fff;
  border: 1px solid #99f6e4;
  border-radius: 0.5rem;
  overflow: hidden;
  min-height: 25rem;
}
#tabuMat .tabulator-selected {
  background-color: #b3e0ff !important;
}
#tabuMat .tabulator-header {
  background: #f0fdfa;
  color: #134e4a;
  font-weight: 600;
}
.correlativas-page .btn-teal {
  background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%);
  border: none;
  color: #fff;
  font-weight: 600;
  border-radius: 0.5rem;
  padding: 0.6rem 1.25rem;
}
.correlativas-page .btn-teal:hover {
  background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
  color: #fff;
}
.correlativas-page .resumen-correlativa {
  background: #f0fdfa;
  border: 1px solid #99f6e4;
  border-radius: 0.5rem;
  padding: 1rem 1.5rem;
}
.correlativas-page .resumen-correlativa .form-control {
  background: #fff;
  border-color: #99f6e4;
}
#llenarMaterias { display: none !important; }
.align-items-center {
  align-items: stretch !important;
}
</style>

<!-- Modal -->
<div class="modal" id="pinModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Ingresar PIN</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-warning text-center" role="alert">
            Se desactiva el PIN mientras dure la sesión actual. Si se cierra el navegador, se deberá ingresar nuevamente.
        </div>
        <input type="text" id="pinInput" class="form-control text-center" placeholder="Ingrese su PIN">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="asignarPin()">Asignar PIN</button>
      </div>
    </div>
  </div>
</div>

<div class="correlativas-page">
<div class="container mb-4">
  <div class="text-center mb-4">
    <h1 style="font-family: 'Anton', sans-serif; font-size: clamp(1.5rem, 3.5vw, 2.5rem); color: #0f766e; letter-spacing: 0.02em;">Ver materias y sus correlativas</h1>
  </div>

  <div class="row justify-content-center">
    <div class="col-12">
      <div class="card card-correlativas mb-4">
        <div class="card-header">Correlativas por carrera</div>
        <div class="card-body">
          <div id="tablaCorrelativas"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mb-3">
    <h2 style="font-family: 'Anton', sans-serif; font-size: clamp(1.2rem, 2.5vw, 1.8rem); color: #0f766e;">Agregar una nueva correlativa</h2>
  </div>

  <div class="row justify-content-center mb-3">
    <div class="col-auto">
      <button type="button" class="btn btn-danger btn-sm me-2" data-toggle="modal" data-target="#pinModal">
        <i class="fas fa-unlock-alt me-1"></i> Desactivar PIN
      </button>
      <button type="button" class="btn btn-outline-secondary btn-sm" id="btnReset">
        <i class="fas fa-lock me-1"></i> Activar PIN
      </button>
    </div>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card card-correlativas">
        <div class="card-header">Seleccionar materia y correlativa</div>
        <div class="card-body">
          <div class="alert alert-info border-0 bg-light mb-4" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Seleccione la carrera y el año</strong> para cargar las materias. Luego haga clic en una materia y use los botones para asignarla.
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-4">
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
            <div id="tabuMat" style="height: 25rem; width: 100%;"></div>
          </div>

          <div id="llenarMaterias"></div>

          <div id="ocultar">
            <input type="hidden" name="label" id="label" value="0"/>
            <input type="hidden" name="materia" id="materia" value="0"/>
          </div>

          <div id="btnEstablecer" class="mb-4">
            <div class="d-flex gap-2 justify-content-center flex-wrap">
              <button type="button" class="btn btn-teal" id="setMateria">
                <i class="fas fa-book me-1"></i> Establecer Materia
              </button>
              <button type="button" class="btn btn-warning" id="setCorrelativa">
                <i class="fas fa-link me-1"></i> Establecer Correlativa
              </button>
            </div>
          </div>

          <div class="resumen-correlativa mb-4">
            <form id="enviar" method="POST" action="../xmlhttp/xmlhttp_correlativas.php">
              <div class="row align-items-center g-3">
                <div class="col-md-5">
                  <label class="form-label small text-muted mb-1">Materia</label>
                  <input type="text" class="form-control" name="sendNombreMateria" id="sendNombreMateria" placeholder="—" readonly/>
                  <input type="hidden" name="sendMateria" id="sendMateria" value="0"/>
                </div>
                <div class="col-md-5">
                  <label class="form-label small text-muted mb-1">Correlativa</label>
                  <input type="text" class="form-control" name="sendNombreCorrelativa" id="sendNombreCorrelativa" placeholder="—" readonly/>
                  <input type="hidden" name="sendCorrelativa" id="sendCorrelativa" value="0"/>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                  <button type="button" class="btn btn-danger w-100" id="enviarDatos">
                    <i class="fas fa-paper-plane me-1"></i> Enviar
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>






<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>

<script src="../js/pages/correlativas.js"></script>