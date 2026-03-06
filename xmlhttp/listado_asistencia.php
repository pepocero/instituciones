<?php
$template_override = 'nocss'; //ESTO HACE USAR OTRO TEMPLATE PARA ESTA HOJA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


$fecha = Input::get('sendfecha');
$materia = Input::get('sendmateria');
$carrera = Input::get('sendcarrera');
$division = Input::get('sendivision');
$instId = getInstitucionIdForRead();

$query = $db->query("   SELECT DISTINCT aa_alumnos.nombre, aa_alumnos.apellido, aa_alumnos.dni
                        FROM aa_alumnos, aa_cuatrimestres
                        WHERE aa_cuatrimestres.ano_lectivo = ? AND aa_cuatrimestres.materia = ? AND aa_cuatrimestres.carrera = ? AND aa_cuatrimestres.alumno = aa_alumnos.id
                        AND aa_alumnos.institucion_id = ? AND aa_cuatrimestres.institucion_id = ?
                        ORDER BY aa_alumnos.apellido ASC, aa_alumnos.nombre ASC", [$fecha, $materia, $carrera, $instId, $instId]
                        )->results();

$jsonquery = json_encode($query);

//echo $jsonquery;

$nombreCarrera = $db->query("SELECT carrera FROM aa_carreras WHERE id = ? AND institucion_id = ?", [$carrera, $instId])->results();

foreach ($nombreCarrera as $data) {
  $carname = $data->carrera;
}

$nombreMateria = $db->query("SELECT materia FROM aa_materias WHERE id = ? AND institucion_id = ?", [$materia, $instId])->results();

foreach ($nombreMateria as $data2) {
  $matname = $data2->materia;
}
//echo $jsonquery;


?>
<style>
    @media print {
  #printButton {
    display: none;
  }
  #back {
    display: none;
  }
  @page {size: landscape;}
}

body { 
      font-size: 10pt !important;
      font-family: Arial, Helvetica, sans-serif !important;
}

#tabla{
  border: 1px solid black;
  border-collapse: collapse;
}

#back {
    background-color: yellow;
    padding: 5px 10px 5px 10px;
}

#printButton {
    background-color: blue;
    color: white;
    padding: 5px 10px 5px 10px;
}

</style>


<!-- ESTO ES PARA IMPRIMIR, POR ESO NO TIENE BOOTSTRAP Y HAY SOLO HTML -->
<center>
<table border=0>
    
        <td style="width: 4cm;"><img src="../images/logo_black.png" class="float-start" style="height: 150px;"></td>

        <td style="vertical-align: top;">ASISTENCIA DE ALUMNOS - CICLO LECTIVO <?php echo $fecha; ?> - ESCUELA DE TEATRO DE BAHÍA BLANCA <br/><br/><br/><br/>
        Carrera: <b> <?php echo $carname; ?> </b> <br/><br/>
        División: <?php echo $division; ?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Asignatura: <b> <?php echo $matname; ?> </b>
        </td>
        <td><br/><br/>Día/Hora: ............... <br/><br/> 
            Docente: .............. <br/>
        </td>
    
</table>
<hr>
<p style="font-size: 11px;">Completar Día/Mes. No saltear días. Sólo completar presentes (P), ausentes (A). No tachar ni agregar alumnos ni hacer rayas horizontales. En días sin clases marcar con una línea vertical y justificar en el margen inferior (paro, licencia, etc.)</p>

<br/><br/> 
</center>

<table style="border: 1px solid black; border-collapse: collapse;">
    <tr style="border: 1px solid black; border-collapse: collapse;">
        <th style="width: 150px; border: 1px solid black; border-collapse: collapse;">Apellido</th>
        <th style="width: 150px; border: 1px solid black; border-collapse: collapse;">Nombre</th>
    
    <?php
        for ($i=0; $i < 31; $i++) { 
            echo "<th style='width:50px; border: 1px solid black; border-collapse: collapse;'></th>";
        }
    ?>
    </tr>

    
        <?php foreach ($query as $data) { 
            echo "<tr>";
            echo "<td style='border: 1px solid black; border-collapse: collapse;'>".$data->apellido."</td>";
            echo "<td style='border: 1px solid black; border-collapse: collapse;'>".$data->nombre."</td>";   
            for ($i=0; $i < 31; $i++) { 
                echo "<td style='width:50px; border: 1px solid black; border-collapse: collapse;'></td>";
            }  
            echo "</tr>";
        }
        
        ?>
     
</table>

<br/><br/>
<center>
<button id="back" onclick="window.location.href='../php/listado_asistencia.php'">VOLVER</button>
    
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;   

<button id="printButton" onclick="window.print();" > Imprimir </button>

</center>


<script>
   
</script>







        










<!-- <?php //require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?> -->



