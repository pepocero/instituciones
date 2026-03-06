<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
.card-nueva-materia {
  background: linear-gradient(135deg, #fffbf5 0%, #fef6eb 50%, #fff8f0 100%);
  border: 1px solid rgba(160, 42, 11, 0.1);
  box-shadow: 0 4px 16px rgba(160, 42, 11, 0.06), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.5rem;
}
.card-nueva-materia .card-header {
  background: linear-gradient(to right, rgba(160, 42, 11, 0.08), rgba(160, 42, 11, 0.04));
  border-bottom: 1px solid rgba(160, 42, 11, 0.12);
  font-weight: 600;
  color: #7c2d12;
}
</style>


<div class="container col d-flex justify-content-center">
  <p style="font-family: 'Anton', sans-serif; font-size: 3vw; color: red;"> Editar Materias</p>
</div>

<!-- TABLA MATERIAS -------------------------------------------------------------------------------------------------------------->

<div class="alert alert-danger text-center" role="alert">
  <i class="fas fa-exclamation-circle"></i> &nbsp;&nbsp;&nbsp; CUIDADO: Lo que haces aquí tiene eco en la eternidad.... <br>
  <b>Si eliminas una materia o le cambias el nombre esto influye en todo el sistema, así que efectúa cambios con atención y cuidado...</b><br>
  
</div>




<div class="container d-flex justify-content-center">
<div class="alert alert-warning text-center col-md-5" role="alert">
  <i class="fas fa-lightbulb"></i> &nbsp;&nbsp;&nbsp; Para editar el nombre de una materia, haga <b>clic derecho</b> sobre ella y elija <b>Editar Nombre de materia</b> en el menú contextual.
</div>
</div>


<div style="height: 5rem;"></div><!-- ESPACIO VERTICAL -->


<!-- FILTRO ----------------------------------------------------------------------------------------------------------------------->
<div class="form-row">
<select id="filter-field" class="form-select col-md-3" id="selector">
    <option value="0" selected>Filtrar por...</option>
    <option value="carrera">Carrera</option>
    <option value="materia">Materia</option>
  </select>

<input id="filter-value" type="text" placeholder="Buscar..." class="form-control col-md-3">

<button class="col-md-2 btn text-white" id="clear" style="margin-left: 2px; background-color: #1DA70A;">Limpiar</button>
</div>

 <!-- FIN FILTRO ------------------------------------------------------------------------------------------------------------------->

<div style="height: 1rem;"></div><!-- ESPACIO VERTICAL -->

<div id="tablaMaterias"></div>


<div style="height: 3rem;"></div>
<hr>
<div class="container col d-flex justify-content-center mb-3">
  <p style="font-family: 'Anton', sans-serif; font-size: clamp(1.5rem, 3vw, 2.5rem); color: #A02A0B;"> Agregar una nueva materia </p>
</div>



<!-- AGREGAR NUEVA MATERIA --------------------------------------------------------------------------------------------------------->

<div class="container">
  <div class="card card-nueva-materia mb-4">
    <div class="card-header">Nueva materia</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-4">
          <label for="selectCarrera" class="form-label">Carrera *</label>
          <select class="form-select" id="selectCarrera" name="selectCarrera">
            <option value="0" selected>Seleccionar carrera</option>
              <?php
                $listCarreras = $db->query("SELECT * FROM aa_carreras")->results();
                foreach ($listCarreras as $carrera) {
                  echo "<option value='".$carrera->id."'>".htmlspecialchars($carrera->carrera)."</option>";
                }
            ?>
          </select>
        </div>
        <div class="col-md-4">
          <label for="materiasAnios" class="form-label">Año *</label>
          <div id="llenarAnios">
            <select class="form-select" id="materiasAnios" disabled>
              <option value="0" selected>Seleccione carrera primero</option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <label for="newmat" class="form-label">Nombre de la materia *</label>
          <input type="text" class="form-control" id="newmat" name="newmat" placeholder="Ej: Matemática I">
        </div>
      </div>
      <div class="row mt-3">
        <div class="col-12 text-center">
          <button class="btn btn-warning fw-bolder px-4" id="btnGuardar">Guardar materia</button>
          <button class="btn btn-outline-secondary px-4" id="btnLimpiarMateria">Limpiar datos</button>
        </div>
      </div>
    </div>
  </div>
</div>






<div style="height: 15rem;"></div><!-- ESPACIO VERTICAL -->

<!--FOOTER-->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>

<link rel="stylesheet" type="text/css" href="<?= $us_url_root ?>css/tabulator/rojo.css">

<script src="../js/pages/editar_materias.js"></script>