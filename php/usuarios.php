<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


?>


<div style="height: 7vh;"></div><!-- Espacio Vertical -->

<div class="container col d-flex justify-content-center">
  <h1>VER O EDITAR USUARIOS</h1>
</div>

<div class="container col d-flex justify-content-center">
  <div class="alert alert-warning col-md-6" role="alert">
    <p><i class="fa-solid fa-lightbulb" style="margin-right: 5px;"></i>Al hacer doble clic en el usuario se accede a su ficha legajo.</p>
    <p><i class="fa-solid fa-lightbulb" style="margin-right: 5px;"></i>Si el usuario no tiene legajo, se puede dar de alta en la sección de Alta de Alumnos, con los datos de dni y e-mail que se le asignaron al usuario.</p>
  </div>
</div>



<form id="sendDni" action="../ajax/users.php" method="POST">
    <!-- hidden input to send id -->
    <input type="hidden" name="dni" id="dni">
    <input type="hidden" name="control" id="control" value="verUser">
</form>

<div id="tabla_usuarios"></div>

<div class="container col d-flex justify-content-center">
  <h1></h1>
</div>

<div id="alumno"></div>


<!-- FOOTER -->
<div style="height: 20vh;"></div><!-- Espacio Vertical -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>
<!--css link -->
<link rel="stylesheet" href="../css/tabulator/lila.css">

<script src="../js/pages/usuarios.js"></script>