<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
.cert-regular-card {
  background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #ecfdf5 100%);
  border: 1px solid rgba(22, 163, 74, 0.15);
  box-shadow: 0 4px 20px rgba(22, 163, 74, 0.08), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 0.75rem;
  overflow: hidden;
}
.cert-regular-card .cert-header {
  background: linear-gradient(to right, rgba(22, 163, 74, 0.12), rgba(22, 163, 74, 0.05));
  border-bottom: 1px solid rgba(22, 163, 74, 0.18);
  padding: 1rem 1.5rem;
  font-weight: 600;
  color: #166534;
  font-size: 1.1rem;
}
.cert-regular-card .cert-body {
  padding: 1.5rem;
}
.cert-regular-card .cert-steps {
  list-style: none;
  padding-left: 0;
  margin: 0;
  counter-reset: step;
}
.cert-regular-card .cert-steps li {
  position: relative;
  padding: 0.85rem 0 0.85rem 2.5rem;
  border-bottom: 1px solid rgba(22, 163, 74, 0.1);
  color: #374151;
  font-size: 0.95rem;
  line-height: 1.5;
}
.cert-regular-card .cert-steps li:last-child { border-bottom: none; }
.cert-regular-card .cert-steps li::before {
  counter-increment: step;
  content: counter(step);
  position: absolute;
  left: 0;
  top: 0.75rem;
  width: 1.6rem;
  height: 1.6rem;
  background: rgba(22, 163, 74, 0.2);
  color: #166534;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.8rem;
  font-weight: 700;
}
.cert-regular-card .cert-btn-wrap {
  padding: 1.25rem 1.5rem;
  border-top: 1px solid rgba(22, 163, 74, 0.12);
  background: rgba(22, 163, 74, 0.03);
  text-align: center;
}
</style>
<link rel="stylesheet" type="text/css" href="../css/custom.css">

<div class="container py-4 d-print-none">
  <div class="text-center mb-4">
    <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(1.5rem, 3.5vw, 2.5rem); color: #166534; letter-spacing: 0.02em;">CERTIFICADOS DE ALUMNO REGULAR</h1>
    <p class="text-muted mb-0">Pasos para obtener el certificado de alumno regular</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card cert-regular-card">
        <div class="cert-header">
          <i class="fas fa-info-circle mr-2"></i>Instrucciones
        </div>
        <div class="cert-body">
          <ol class="cert-steps">
            <li>Para obtener un certificado de alumno regular debe dirigirse a la sección <strong>Alumnos → Ficha Legajo</strong></li>
            <li>En la lista que se muestra, seleccionar al alumno que necesite. Puede realizar búsquedas por DNI o por Apellido.</li>
            <li>Al seleccionar al alumno se activa un botón que dice "Ver Ficha". Al hacer clic sobre él se accede a la ficha legajo del alumno.</li>
            <li>Bajar hasta la sección <strong>"Imprimir Certificado de Alumno Regular"</strong></li>
            <li>Al darle al botón accedemos al certificado, listo para imprimir.</li>
          </ol>
        </div>
        <div class="cert-btn-wrap">
          <a href="../php/buscar_alumno.php" class="btn btn-success px-4 fw-bold">
            <i class="fas fa-user-graduate mr-2"></i>Ir a la Ficha de Alumnos
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>




