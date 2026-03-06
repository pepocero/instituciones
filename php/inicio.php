<?php

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}



?>


<link rel="stylesheet" type="text/css" href="../css/inicio.css">


<div class="container col d-flex justify-content-center">
  <p style="font-family: 'Anton', sans-serif; font-size: 3vw;">  </p>
</div>



<!-- --------------------------------------------------------------------------------------------------------------------------------
                                                ACCESOS DIRECTOS
-------------------------------------------------------------------------------------------------------------------------------- -->

<div class="container col d-flex justify-content-center">
  <p class="titulo"> ESCUELA DE TEATRO </p>  
</div>

<div style="height: 1vw;"></div> 

  <ul class="ul-cards">

    <li style="--accent-color: #68AFFF">
      <div class="icon"><img src="../images/icon/alumno.png" style="width: 5rem;"></div>
      <div class="title">LEGAJO DEL ALUMNO</div>
      <div class="content">Ficha legajo del alumno. Asignar notas, inscribir a materias, eliminar alumno.</div>
      <a href="buscar_alumno.php" class="btn" style="background-color: #68AFFF; color:#FFF;">ACCEDER</a>
    </li>

    <li style="--accent-color: #FFA44B">
      <div class="icon"><img src="../images/icon/alumnoplus.png" style="width: 5rem;"></div>
      <div class="title">ALTA ALUMNOS</div>
      <div class="content">Sección en la que se puede dar de alta a un alumno nuevo.</div>
      <a href="alta_alumnos.php" class="btn" style="background-color: #FFA44B; color:#FFF;">ACCEDER</a>
    </li>

    <li style="--accent-color: #EF6968">
      <div class="icon"><img src="../images/icon/professor.png" style="width: 5rem;"></div> <!-- <i class="fa-solid fa-person"></i> -->
      <div class="title">LEGAJO PROFESOR</div>
      <div class="content">Aquí se pueden consultar los datos de los profesores, asignar o ver materias.</div>
      <a href="buscar_profesor.php" class="btn" style="background-color: #EF6968; color:#FFF;">ACCEDER</a>
    </li>

    <li style="--accent-color: #0ED2D1">
      <div class="icon"><img src="../images/icon/profeplus.png" style="width: 5rem;"></div> <!--<i class="fa-solid fa-user-plus"></i>-->
      <div class="title">ALTA PROFESOR</div>
      <div class="content">Dar de alta a un nuevo profesor.</div>
      <a href="alta_profesores.php" class="btn" style="background-color: #0ED2D1; color:#FFF;">ACCEDER</a>
    </li>

    <li style="--accent-color: #c66fa7">
      <div class="icon"><img src="../images/icon/preincripcion.png" style="width: 4rem;"></div>
      <div class="title">PRE-INSCRIPCIONES</div>
      <div class="content">Consultar las solicitudes de inscripcion de los alumnos.</div>
      <a href="preinscripciones.php" class="btn" style="background-color: #c66fa7; color:#FFF;">ACCEDER</a>
    </li>

    <li style="--accent-color: #ccb033">
      <div class="icon"><img src="../images/icon/asistencias.png" style="width: 4rem;"></div>
      <div class="title">ASISTENCIAS</div>
      <div class="content">Listado de asistencias de alumnos a una determinada materia.</div>
      <a href="listado_asistencia.php" class="btn" style="background-color: #ccb033; color:#FFF;">ACCEDER</a>
    </li>

    <li style="--accent-color: #AF1111">
      <div class="icon"><img src="../images/icon/certification.png" style="width: 5rem;"></div>
      <div class="title">CERTIFICADOS ANALÍTICOS</div>
      <div class="content">Certificado análitico listo para imprimir .</div>
      <a href="certificados_analitico.php" class="btn" style="background-color: #AF1111; color:#FFF;">ACCEDER</a>
    </li>

    <li style="--accent-color: #c66fa7">
      <div class="icon"><img src="../images/icon/professormateria.png" style="width: 5rem;"></div>
      <div class="title">MATERIAS PROFESOR</div>
      <div class="content">Aquí se pueden consultar las materias que tiene cada profesor.</div>
      <a href="ver_materias_profesor.php" class="btn" style="background-color: #c66fa7; color:#FFF;">ACCEDER</a>
    </li>

    <li style="--accent-color: #9B59B6">
      <div class="icon"><i class="fas fa-exchange-alt" style="font-size: 3rem;"></i></div>
      <div class="title">SUSTITUCIONES PROFESOR</div>
      <div class="content">Registrar sustituciones temporales (vacaciones, baja médica)</div>
      <a href="sustituciones_profesor.php" class="btn" style="background-color: #9B59B6; color:#FFF;">ACCEDER</a>
    </li>

    <li style="--accent-color: #258E17">
      <div class="icon"><img src="../images/icon/correlativas4.png" style="width: 4.5rem;"></div>
      <div class="title">VER CORRELATIVAS</div>
      <div class="content">Aquí se pueden consultar todas las materias con sus correspondientes correlativas.</div>
      <a href="correlativas.php" class="btn" style="background-color: #258E17; color:#FFF;">ACCEDER</a>
    </li>

    <li style="--accent-color: #EF6968">
      <div class="icon"><img src="../images/icon/estadisticas4.png" style="width: 4.5rem;"></div>
      <div class="title">ESTADISTICAS</div>
      <div class="content">Acceso a las estadísticas del establecimiento.</div>
      <a href="estadisticas.php" class="btn" style="background-color: #EF6968; color:#FFF;">ACCEDER</a>
    </li>

    <li style="--accent-color: #FFA44B">
      <div class="icon"><img src="../images/icon/certificados.png" style="width: 4.5rem;"></div>
      <div class="title">CERTIFICADO REGULAR</div>
      <div class="content">Acceso al certificado de alumno regular listo para imprimir.</div>
      <a href="certificados_regular.php" class="btn" style="background-color: #FFA44B; color:#FFF;">ACCEDER</a>
    </li>

    <li style="--accent-color: #606585">
      <div class="icon"><img src="../images/icon/documentacion2.png" style="width: 4.5rem;"></div>
      <div class="title">DOCUMENTACIÓN</div>
      <div class="content">Acceso a la documentación de la web.</div>
      <a href="https://pepocero.gitbook.io/escuela-de-teatro/" target="_blank" class="btn" style="background-color: #606585; color:#FFF;">ACCEDER</a>
    </li>
    
  </ul>






<div style="height: 15rem;"></div>



















<div style="height: 10rem;"></div>


<!-- ------------------------------------------------------------------------------------------------------------------------------ -->
<!--                                                              ARTICULOS                                                         -->
<!-- ------------------------------------------------------------------------------------------------------------------------------ -->
<!--
<div class="container col d-flex justify-content-center">
  <p style="font-family: 'Anton', sans-serif; font-size: 3vw;"> Artículos </p> 
</div>

<div class="container d-flex justify-content-center">
    <div class="alert alert-warning" role="alert">
      (Para abrir un artículo hacer doble clic en el título)
    </div>
</div>


<div class="container d-flex justify-content-center col-md-6">
  <div id="example-table"></div>
</div>
-->

<!-- <div id="txtHint"></div> -->








<div style="height: 18rem;"></div>


<!-- MODAL QUE MUESTRA LOS ARTICULOS -->
<div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Artículo seleccionado:</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div id="txtHint"></div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>






<div style="height: 15rem;"></div>




<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>

<script type="text/javascript" src="../js/moment.js"></script>
<!-- <script type="text/javascript" src="../js/pages/inicio.js"></script> -->




