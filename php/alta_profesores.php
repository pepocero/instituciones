<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$provincias = $db->query("SELECT * FROM provincias")->results();
$error = Input::get('error');

if($error == 1){
  echo "<div class='alert alert-danger text-center fw-bold'>El DNI ya existe en la base de datos.</div>";
}
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
.card-alta-profesor {
  background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%);
  border: 1px solid rgba(22, 163, 74, 0.15);
  box-shadow: 0 4px 16px rgba(22, 163, 74, 0.08), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.5rem;
  overflow: hidden;
}
.card-alta-profesor .card-header {
  background: linear-gradient(to right, rgba(22, 163, 74, 0.15), rgba(34, 197, 94, 0.08));
  border-bottom: 1px solid rgba(22, 163, 74, 0.2);
  font-weight: 600;
  color: #166534;
  padding: 0.85rem 1.25rem;
}
.card-alta-profesor .section-header {
  font-size: 0.9rem;
  font-weight: 600;
  color: #166534;
  margin: 1.25rem 0 0.75rem 0;
  padding-bottom: 0.35rem;
  border-bottom: 1px solid rgba(22, 163, 74, 0.25);
}
.card-alta-profesor .section-header:first-child { margin-top: 0; }
.card-alta-profesor .form-control,
.card-alta-profesor .form-select {
  background-color: #fff;
  border-color: rgba(22, 163, 74, 0.25);
}
.card-alta-profesor .form-control:focus,
.card-alta-profesor .form-select:focus {
  border-color: rgba(22, 163, 74, 0.5);
  box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.12);
}
</style>

<div class="container mb-4">
  <div class="text-center mb-4">
    <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(2rem, 4vw, 3rem); color: #166534; letter-spacing: 0.02em;">ALTA DE PROFESORES</h1>
    <p class="lead text-muted">Complete los datos para dar de alta a un nuevo profesor</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card card-alta-profesor">
        <div class="card-header">Datos del profesor</div>
        <div class="card-body">
          <form method="POST" action="../crud/insert_prof.php">

            <div class="section-header">Datos personales</div>
            <div class="row g-3">
              <div class="col-md-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre" required>
              </div>
              <div class="col-md-3">
                <label for="apellido" class="form-label">Apellido</label>
                <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Apellido" required>
              </div>
              <div class="col-md-2">
                <label for="dni" class="form-label">DNI</label>
                <input type="number" class="form-control" id="dni" name="dni" placeholder="DNI" required onkeydown="noPuntoComa(event)" onkeypress="limitKeypress(event,this.value,8)">
              </div>
              <div class="col-md-2">
                <label for="cuil" class="form-label">CUIL</label>
                <input type="number" class="form-control" id="cuil" name="cuil" placeholder="CUIL" required onkeydown="noPuntoComa(event)" onkeypress="limitKeypress(event,this.value,12)">
              </div>
              <div class="col-md-2">
                <label for="sexo" class="form-label">Sexo</label>
                <select id="sexo" class="form-select" name="sexo">
                  <option value="M" selected>Masculino</option>
                  <option value="F">Femenino</option>
                </select>
              </div>
              <div class="col-md-3">
                <label for="fecha_nac" class="form-label">Fecha de nacimiento</label>
                <input type="date" class="form-control" id="fecha_nac" name="fecha_nac" required>
              </div>
              <div class="col-md-5">
                <label for="c_nacimiento" class="form-label">Ciudad de nacimiento</label>
                <input type="text" class="form-control" id="c_nacimiento" name="c_nacimiento" placeholder="Ciudad de nacimiento" required>
              </div>
            </div>

            <div class="section-header">Contacto</div>
            <div class="row g-3">
              <div class="col-md-4">
                <label for="telefono" class="form-label">Teléfono</label>
                <input type="number" class="form-control" id="telefono" name="telefono" placeholder="Teléfono" onkeydown="noPuntoComa(event)" required>
              </div>
              <div class="col-md-4">
                <label for="celular" class="form-label">Celular</label>
                <input type="number" class="form-control" id="celular" name="celular" placeholder="Celular" onkeydown="noPuntoComa(event)">
              </div>
              <div class="col-md-12">
                <label for="email" class="form-label">E-mail</label>
                <input type="text" class="form-control" id="email" name="email" placeholder="correo@ejemplo.com">
              </div>
            </div>

            <div class="section-header">Dirección</div>
            <div class="row g-3">
              <div class="col-md-4">
                <label for="c_residencia" class="form-label">Ciudad de residencia</label>
                <input type="text" class="form-control" id="c_residencia" name="c_residencia" placeholder="Ciudad de residencia" required>
              </div>
              <div class="col-md-5">
                <label for="direccion" class="form-label">Dirección de residencia</label>
                <input type="text" class="form-control" id="direccion" name="direccion" placeholder="Calle, número, piso..." required>
              </div>
              <div class="col-md-2">
                <label for="cp" class="form-label">Código postal</label>
                <input type="text" class="form-control" id="cp" name="cp" placeholder="CP" required>
              </div>
            </div>

            <input type="hidden" id="insert" name="insert" value="insertAlumn">

            <div class="form-check mt-4 mb-3">
              <input class="form-check-input" type="checkbox" id="flexCheckDefault" required>
              <label class="form-check-label" for="flexCheckDefault">
                He comprobado todos los datos y son correctos
              </label>
            </div>

            <div class="text-center pt-2">
              <button type="submit" class="btn btn-warning px-5 fw-bolder">Dar de Alta</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>


<!--FOOTER-->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>


<script src="<?=$us_url_root?>js/tables.js"></script> 
<script src="<?=$us_url_root?>js/validacionalta.js"></script> 



