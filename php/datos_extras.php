<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$campos_extras = $db->query("SELECT * FROM aa_campos_extras")->results();
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
.datos-extras-card {
  background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 50%, #e2e8f0 100%);
  border: 1px solid rgba(71, 85, 105, 0.12);
  box-shadow: 0 4px 20px rgba(71, 85, 105, 0.06), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.75rem;
  overflow: hidden;
}
.datos-extras-card .card-header {
  background: linear-gradient(to right, rgba(71, 85, 105, 0.1), rgba(71, 85, 105, 0.04));
  border-bottom: 1px solid rgba(71, 85, 105, 0.12);
  padding: 0.85rem 1.25rem;
  font-weight: 600;
  color: #334155;
  font-size: 1rem;
}
.datos-extras-card .card-body {
  padding: 1.25rem;
  background: #fff;
}
.datos-extras-card .form-control {
  border-color: rgba(71, 85, 105, 0.25);
}
.datos-extras-card .form-control:focus {
  border-color: rgba(71, 85, 105, 0.5);
  box-shadow: 0 0 0 3px rgba(71, 85, 105, 0.1);
}
.datos-extras-card.card-ver { background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 50%, #93c5fd 100%); border-color: rgba(59, 130, 246, 0.3); }
.datos-extras-card.card-ver .card-header { background: linear-gradient(to right, rgba(59, 130, 246, 0.2), rgba(59, 130, 246, 0.08)); border-color: rgba(59, 130, 246, 0.2); color: #1e40af; }
.datos-extras-card.card-agregar { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 50%, #6ee7b7 100%); border-color: rgba(16, 185, 129, 0.3); }
.datos-extras-card.card-agregar .card-header { background: linear-gradient(to right, rgba(16, 185, 129, 0.2), rgba(16, 185, 129, 0.08)); border-color: rgba(16, 185, 129, 0.2); color: #047857; }
.datos-extras-card.card-editar { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 50%, #fcd34d 100%); border-color: rgba(245, 158, 11, 0.3); }
.datos-extras-card.card-editar .card-header { background: linear-gradient(to right, rgba(245, 158, 11, 0.2), rgba(245, 158, 11, 0.08)); border-color: rgba(245, 158, 11, 0.2); color: #b45309; }
.datos-extras-card.card-eliminar { background: linear-gradient(135deg, #fee2e2 0%, #fecaca 50%, #fca5a5 100%); border-color: rgba(239, 68, 68, 0.3); }
.datos-extras-card.card-eliminar .card-header { background: linear-gradient(to right, rgba(239, 68, 68, 0.2), rgba(239, 68, 68, 0.08)); border-color: rgba(239, 68, 68, 0.2); color: #b91c1c; }
.datos-extras-row {
  padding: 0.6rem 0;
  border-bottom: 1px solid rgba(71, 85, 105, 0.08);
}
.datos-extras-row:last-child { border-bottom: none; }
.datos-extras-row .input-group-text {
  min-width: 120px;
  background: #f8fafc;
  border-color: rgba(71, 85, 105, 0.2);
}
</style>

<div class="container py-4">
  <div class="text-center mb-4">
    <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(1.5rem, 3.5vw, 2.5rem); color: #334155; letter-spacing: 0.02em;">DATOS EXTRAS</h1>
    <p class="text-muted mb-0">Administre los campos adicionales del sistema</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card datos-extras-card card-ver mb-4">
        <div class="card-header">
          <i class="fas fa-list mr-2"></i>Ver datos extras
        </div>
        <div class="card-body">
          <div id="tablaExtras"></div>
        </div>
      </div>

      <div class="card datos-extras-card card-agregar mb-4">
        <div class="card-header">
          <i class="fas fa-plus-circle mr-2"></i>Agregar nuevo dato adicional
        </div>
        <div class="card-body">
          <form action="../crud/add_extras.php" method="POST">
            <input type="hidden" name="control" value="add_extra">
            <div class="input-group">
              <span class="input-group-text">Nuevo campo</span>
              <input type="text" class="form-control" id="campo" name="campo" placeholder="Nombre del campo" required>
              <button type="submit" class="btn btn-warning font-weight-bold">Agregar</button>
            </div>
          </form>
        </div>
      </div>

      <div class="card datos-extras-card card-editar mb-4">
        <div class="card-header">
          <i class="fas fa-edit mr-2"></i>Editar dato adicional
        </div>
        <div class="card-body">
          <?php foreach($campos_extras as $campo): ?>
          <form action="../crud/add_extras.php" method="post" class="datos-extras-row">
            <input type="hidden" name="control" value="edit">
            <input type="hidden" name="idextras" value="<?= $campo->id ?>">
            <div class="input-group input-group-sm">
              <span class="input-group-text"><?= htmlspecialchars($campo->campo) ?></span>
              <input type="text" class="form-control" name="campo" placeholder="Nuevo nombre" required>
              <button type="submit" class="btn btn-primary">Editar</button>
            </div>
          </form>
          <?php endforeach; ?>
          <?php if (empty($campos_extras)): ?>
          <p class="text-muted small mb-0">No hay datos extra configurados. Agregue uno arriba.</p>
          <?php endif; ?>
        </div>
      </div>

      <div class="card datos-extras-card card-eliminar mb-4">
        <div class="card-header">
          <i class="fas fa-trash-alt mr-2"></i>Eliminar dato adicional
        </div>
        <div class="card-body">
          <?php foreach($campos_extras as $campo): ?>
          <form action="../crud/add_extras.php" method="post" class="datos-extras-row">
            <input type="hidden" name="control" value="delete">
            <input type="hidden" name="idextras" value="<?= $campo->id ?>">
            <div class="input-group input-group-sm">
              <span class="input-group-text"><?= htmlspecialchars($campo->campo) ?></span>
              <button type="submit" class="btn btn-danger">Eliminar</button>
            </div>
          </form>
          <?php endforeach; ?>
          <?php if (empty($campos_extras)): ?>
          <p class="text-muted small mb-0">No hay datos extra para eliminar.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>


<script type="text/javascript" src="../js/pages/datosextras.js"></script>