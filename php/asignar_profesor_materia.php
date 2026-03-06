<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$instId = getInstitucionId();
$instIdRead = getInstitucionIdForRead();
if (Input::exists()) {
    if ($instId === 0) { die('Sin permisos.'); }
    // Input::get aplica htmlspecialchars y corrompe el JSON; usar $_POST directamente
    $sendMateria = isset($_POST['sendMateria']) ? $_POST['sendMateria'] : '';
    $sendProfesor = isset($_POST['sendProfesor']) ? (int) $_POST['sendProfesor'] : 0;
    $sendFechaAsignacion = isset($_POST['sendFechaAsignacion']) ? trim($_POST['sendFechaAsignacion']) : '';

    if ($sendMateria !== '' && $sendMateria !== '[]' && $sendProfesor > 0 && $sendFechaAsignacion !== '') {
        $fechaAsignacion = null;
        if (preg_match('/^(\d{4})-(\d{2})$/', $sendFechaAsignacion, $m)) {
            $fechaAsignacion = $m[1] . '-' . $m[2] . '-01';
        }
        if (!$fechaAsignacion) {
            die("Fecha de asignación inválida.");
        }

        // Asegurar que la columna fecha_asignacion existe (migración)
        if (!$db->columnExists('aa_profesor_materia', 'fecha_asignacion')) {
            $db->addColumn('aa_profesor_materia', 'fecha_asignacion', 'DATE NULL DEFAULT NULL');
        }

        $json = html_entity_decode($sendMateria, ENT_QUOTES, 'UTF-8');
        $array_materias = json_decode($json);

        if ($array_materias && is_array($array_materias)) {
            $duplicados = array();
            $insertados = 0;

            foreach ($array_materias as $materia) {
                $idMateria = (int) (is_object($materia) ? $materia->id : $materia['id']);
                $nombreMateria = is_object($materia) ? (isset($materia->materia) ? $materia->materia : '') : (isset($materia['materia']) ? $materia['materia'] : '');
                if ($idMateria <= 0) continue;

                // Comprobar si ya existe la asignación (profesor + materia + mismo mes/año)
                $existe = $db->get('aa_profesor_materia', array(
                    'profesor' => $sendProfesor,
                    'materia' => $idMateria,
                    'fecha_asignacion' => $fechaAsignacion,
                    'institucion_id' => $instId,
                ));

                if ($existe && $existe->count() > 0) {
                    $primero = $existe->first();
                    $fechaMostrar = isset($primero->fecha_asignacion) && $primero->fecha_asignacion ? date('m/Y', strtotime($primero->fecha_asignacion)) : $sendFechaAsignacion;
                    $duplicados[] = array('nombre' => $nombreMateria ?: 'ID ' . $idMateria, 'fecha' => $fechaMostrar);
                    continue;
                }

                $fields = array(
                    'materia' => $idMateria,
                    'profesor' => $sendProfesor,
                    'fecha_asignacion' => $fechaAsignacion,
                    'institucion_id' => $instId,
                );
                if ($db->insert('aa_profesor_materia', $fields)) {
                    $insertados++;
                } else {
                    $_SESSION['asignar_error'] = 'Error al insertar la materia (ID: ' . $idMateria . '). Compruebe que la columna fecha_asignacion existe en aa_profesor_materia.';
                    header("Location: " . $_SERVER['PHP_SELF'] . ($sendProfesor ? '?id=' . $sendProfesor : ''));
                    exit();
                }
            }

            if (!empty($duplicados)) {
                $_SESSION['asignar_duplicados'] = $duplicados;
                $_SESSION['asignar_insertados'] = $insertados;
            } elseif ($insertados > 0) {
                $_SESSION['asignar_ok'] = $insertados;
            }
            $idUrl = $sendProfesor;
            header("Location: " . $_SERVER['PHP_SELF'] . ($idUrl ? '?id=' . $idUrl : ''));
            exit();
        }
    }
}

$idProfesorUrl = (int) Input::get('id');

$msgDuplicadosData = null;
$msgErrorAsignar = '';
if (isset($_SESSION['asignar_duplicados']) && is_array($_SESSION['asignar_duplicados'])) {
    $msgDuplicadosData = array(
        'duplicados' => $_SESSION['asignar_duplicados'],
        'insertados' => isset($_SESSION['asignar_insertados']) ? (int) $_SESSION['asignar_insertados'] : 0
    );
    unset($_SESSION['asignar_duplicados'], $_SESSION['asignar_insertados']);
}
if (isset($_SESSION['asignar_error'])) {
    $msgErrorAsignar = $_SESSION['asignar_error'];
    unset($_SESSION['asignar_error']);
}
$msgOkAsignar = 0;
if (isset($_SESSION['asignar_ok'])) {
    $msgOkAsignar = (int) $_SESSION['asignar_ok'];
    unset($_SESSION['asignar_ok']);
}

?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
.asignar-profesor-card {
  background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%);
  border: 1px solid rgba(22, 163, 74, 0.12);
  box-shadow: 0 4px 16px rgba(22, 163, 74, 0.06), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.75rem;
  overflow: hidden;
}
.asignar-profesor-card .card-header {
  background: linear-gradient(to right, rgba(22, 163, 74, 0.15), rgba(34, 197, 94, 0.08));
  border-bottom: 1px solid rgba(22, 163, 74, 0.2);
  font-weight: 600;
  color: #166534;
  padding: 1rem 1.5rem;
  font-size: 1.1rem;
}
.asignar-profesor-card .card-body {
  padding: 1.5rem;
}
.asignar-profesor-card .form-label {
  font-weight: 500;
  color: #14532d;
  font-size: 0.9rem;
}
.asignar-profesor-card .form-control,
.asignar-profesor-card .form-select {
  background-color: #fff;
  border-color: rgba(22, 163, 74, 0.25);
  border-radius: 0.5rem;
}
.asignar-profesor-card .form-control:focus,
.asignar-profesor-card .form-select:focus {
  border-color: rgba(22, 163, 74, 0.5);
  box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.12);
}
.asignar-profesor-card #botonEnviar {
  background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
  border: none;
  border-radius: 0.5rem;
  font-weight: 600;
  padding: 0.65rem 1.5rem;
  box-shadow: 0 2px 8px rgba(22, 163, 74, 0.3);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.asignar-profesor-card #botonEnviar:hover:not(:disabled) {
  background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
  box-shadow: 0 4px 12px rgba(22, 163, 74, 0.35);
  transform: translateY(-1px);
}
.asignar-profesor-card #botonEnviar:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
.asignar-profesor-card #btnLimpiarDatos {
  border-color: rgba(22, 163, 74, 0.4);
  color: #166534;
}
.asignar-profesor-card #btnLimpiarDatos:hover,
.asignar-profesor-card #btnVisitarPerfil:hover {
  background-color: rgba(22, 163, 74, 0.08);
  border-color: rgba(22, 163, 74, 0.5);
  color: #14532d;
}
</style>

<div class="container mb-4">
  <div class="text-center mb-4">
    <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(2rem, 4vw, 3rem); color: #166534; letter-spacing: 0.02em;">ASIGNAR MATERIAS A PROFESOR</h1>
    <p class="lead text-muted">Seleccione un profesor, carrera, año y las materias que impartirá.</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card asignar-profesor-card">
        <div class="card-header">Datos de asignación</div>
        <div class="card-body">
          <!-- Fila 1: Filtro profesor | Profesor | Carrera | Año -->
          <div class="row mb-4 align-items-end">
            <div class="col-md-3">
              <label for="filtroProfesor" class="form-label">Filtrar por apellido o DNI</label>
              <input type="text" class="form-control" id="filtroProfesor" placeholder="Escriba apellido o DNI..." autocomplete="off">
            </div>
            <div class="col-md-3">
              <label for="selectProfesor" class="form-label">Profesor</label>
              <select class="form-select" id="selectProfesor" name="selectProfesor">
                <option value="0" selected>Seleccionar un profesor</option>
              </select>
            </div>
            <div class="col-md-3">
              <label for="selectCarrera" class="form-label">Carrera</label>
              <select class="form-select" id="selectCarrera" name="selectCarrera">
                <option value="0" selected>Seleccionar una carrera</option>
                <?php
                $listCarreras = $db->query("SELECT * FROM aa_carreras WHERE institucion_id = ?", [$instIdRead])->results();
                foreach ($listCarreras as $carrera) {
                  echo "<option value='".$carrera->id."'>".htmlspecialchars($carrera->carrera)."</option>";
                }
                ?>
              </select>
            </div>
            <div class="col-md-2">
              <div id="llenarAnios">
                <label for="materiasAnios" class="form-label">Año</label>
                <select class="form-select" id="materiasAnios" name="materiasAnios" disabled>
                  <option value="0" selected>—</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Fila 2: Tabla de materias -->
          <div class="row mb-4">
            <div class="col-12">
              <label class="form-label">Materias a asignar (seleccione una o más)</label>
              <div id="tabuMat"></div>
              <div id="llenarMaterias" style="display:none;"></div>
            </div>
          </div>

          <!-- Fila 3: Fecha asignación -->
          <div class="row mb-4">
            <div class="col-md-4">
              <label for="fechaAsignacion" class="form-label">Fecha de asignación (mes/año)</label>
              <input type="month" class="form-control" id="fechaAsignacion" name="fechaAsignacion" required>
            </div>
          </div>

          <!-- Botones enviar, visitar perfil y limpiar -->
          <div class="row">
            <div class="col-12 d-flex gap-2 flex-wrap align-items-center">
              <button id="botonEnviar" class="btn btn-primary" disabled>ASIGNAR MATERIAS SELECCIONADAS</button>
              <a id="btnVisitarPerfil" href="#" class="btn btn-outline-secondary" style="display:none;">Ver legajo del profesor</a>
              <button type="button" class="btn btn-outline-secondary" id="btnLimpiarDatos">Limpiar datos</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<form id="enviar" method="POST" action="" hidden>
  <input type="hidden" name="sendMateria" id="sendMateria" value="">
  <input type="hidden" name="sendProfesor" id="sendProfesor" value="">
  <input type="hidden" name="sendFechaAsignacion" id="sendFechaAsignacion" value="">
</form>

<input type="hidden" id="idProfesorUrl" value="<?php echo $idProfesorUrl; ?>">

<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>
<script type="text/javascript">
window.MSG_ASIGNAR_DUPLICADOS = <?php echo json_encode($msgDuplicadosData); ?>;
window.MSG_ASIGNAR_ERROR = <?php echo json_encode($msgErrorAsignar); ?>;
window.MSG_ASIGNAR_OK = <?php echo (int) $msgOkAsignar; ?>;
</script>
<script src="<?=$us_url_root?>js/pages/asignar_profesor_materia.js"></script>
