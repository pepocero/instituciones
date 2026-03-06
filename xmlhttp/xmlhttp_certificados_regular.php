<?php
$template_override = 'nocss'; //ESTO HACE USAR OTRO TEMPLATE PARA ESTA HOJA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


if(isset($_POST)) {
    $id = Input::get('idAlumno');
    $instId = getInstitucionIdForRead();
    $datos = $db->query("SELECT * FROM aa_alumnos WHERE id = ? AND institucion_id = ?", [$id, $instId])->results();

    $nombre = $db->results()[0]->nombre;
    $apellido = $db->results()[0]->apellido;
    $dni = $db->results()[0]->dni;

    $nombreApellido = $nombre." ".$apellido;

    $carreras = $db->query("SELECT DISTINCT aa_carreras.carrera 
                FROM aa_cuatrimestres, aa_carreras
                WHERE aa_cuatrimestres.alumno = ? AND aa_cuatrimestres.carrera = aa_carreras.id
                AND aa_cuatrimestres.institucion_id = ? AND aa_carreras.institucion_id = ?
                ", [$id, $instId, $instId])->results();


    foreach ($carreras as $record) {
      $carrera = $record->carrera;
    }
  }

?>

<!-- CSS BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">


<?php
if (empty($carrera)) { ?>
  <div style="height: 4rem;"></div>
	<div class="alert alert-danger" role="alert">El Alumno no esta inscripto en ninguna materia</div>
  <div style="height: 4rem;"></div>

  <div class="container col d-flex justify-content-center">
    <?php echo "<a href='../php/alumno_ficha.php?id=$id' class='btn btn-warning d-print-none'>Volver a la Ficha del Alumno </a>"; ?>
  </div>
<?php }else{ ?>




  <?php
    echo "<a href='../php/ficha_legajo.php?id=$id' class='btn btn-warning d-print-none btn-sm sticky-top'>Volver a la Ficha del Alumno </a>";
  ?>
<hr class="d-print-none"/>

<div class="container col d-flex justify-content-center">

<table class="table table-borderless" id="tabla">
 
  <tbody>
    <tr>
      <td class="border-right-0 col-md-2"> <img src="../images/logo_black.png" class="float-left" style="height: 120px;"></td>

      <td class="text-center col-md-8 border-left-0 border-right-0" style="width:18cm;">
       <p style="font-size: 10px;"> PROVINCIA DE BUENOS AIRES<br>
DIRECCIÓN GENERAL DE CULTURA Y EDUCACIÓN<br>
DIRECCION DE EDUCACION ARTISTICA </p></td>

      <td class="col-md-2 border-left-0" style="float: right;"> <img src="../images/GobiernoBsAs.png" style="width: 130px;"> </td>
      
    </tr>

    <tr>
      <td colspan="3" style="height: 500px"> 

        <p class="text-center" style="font-size: 20px;">ESCUELA DE TEATRO DE BAHÍA BLANCA</p>

<br><br><br><br>
        <p class="text-center" style="font-size: 18px;"><b>CONSTANCIA DE ALUMNO REGULAR</b></p>


        <p class="text-center">
          <br>
          <br>

          Se deja constancia que <strong><?php echo $nombreApellido; ?> </strong> 

          con <strong>DNI: <?php echo $dni; ?> </strong> es alumno regular de la

         <strong>Escuela de Teatro de Bahía Blanca</strong>, de la carrera: 
        </p>
        
        <p class="text-center">
          <strong>
          <?php foreach ($carreras as $value) {
             echo "<br> $value->carrera";
          }?>
        </strong>
        </p>
        <br><br>
        <p class="text-center"> A pedido del/la interesado/a y para ser presentado ante quien corresponda, 
          se extiende la presente en la ciudad de Bahía Blanca
        a los&nbsp; <?php echo date("d");?> días del mes de 
          <?php setlocale(LC_TIME, "spanish");
          echo strftime("%B");?> de <?php echo strftime("%Y");?> .</p>

<!-- LINEA DEL SELLO Y FIRMA -->
        <!-- <div class="row col text-center">
          <div class="col" id="sello">
            <img src="../images/Sello.jpg" class="float-center" style="width: 200px">
            <p>Sello del Establecimiento</p>
          </div>

          <div style="width: 8em;"></div>

          <div class="col" id="firma">
            <img src="../images/FirmaCangelosi.jpg" class="float-center" style="width: 200px">
            <div id="espacio" style="height: 4em;"></div>
            <p>Firma y sello aclaratorio del Director/Secretario</p>
          </div>
        </div>   -->

<!-- FIN DEL SELLO Y FIRMA  -->
        
      </td>            
    </tr>


   
  </tbody>
</table>
</div>

<div style="height: 8rem;" class="d-print-none"></div>
<div class="container d-print-none col d-flex justify-content-center">  
  <button class="btn btn-primary col-md-4 btn-sm" onclick="window.print()">Imprimir</button>
</div>

<?php } ?>



<div style="height: 20rem;" class="d-print-none"></div>

        

<!-- JavaScript Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>